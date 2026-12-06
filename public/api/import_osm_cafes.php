<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->safeLoad();

    require_once __DIR__ . '/../../src/Core/database.php';

    if (!isset($sqlConn) || $sqlConn->connect_error) {
        throw new Exception("Koneksi Database Gagal: " . ($sqlConn->connect_error ?? "Credentials Error"));
    }

    // Default: Yogyakarta center, 5000m radius, max 25 cafes
    $lat = isset($_GET['lat']) && is_numeric($_GET['lat']) ? (float) $_GET['lat'] : -7.783231;
    $lng = isset($_GET['lng']) && is_numeric($_GET['lng']) ? (float) $_GET['lng'] : 110.366857;
    $radiusM = isset($_GET['radius_m']) && is_numeric($_GET['radius_m']) ? min(15000, max(500, (int) $_GET['radius_m'])) : 5000;
    $limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? min(50, max(1, (int) $_GET['limit'])) : 25;

    $overpassQuery = "[out:json][timeout:15];node[\"amenity\"=\"cafe\"][\"name\"](around:{$radiusM},{$lat},{$lng});out {$limit};";

    $endpoints = [
        'https://overpass.kumi.systems/api/interpreter',
        'https://overpass-api.de/api/interpreter',
    ];

    $elements = [];
    $sourceUsed = 'OpenStreetMap Overpass API';

    foreach ($endpoints as $ep) {
        $ch = curl_init($ep);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => 'data=' . urlencode($overpassQuery),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_USERAGENT => 'CoFi-LBS-Geospatial-App/1.0',
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response !== false && $httpCode === 200) {
            $osmData = json_decode($response, true);
            if (!empty($osmData['elements'])) {
                $elements = $osmData['elements'];
                break;
            }
        }
    }

    // Fast fallback: OpenStreetMap Nominatim API strictly bounded to Yogyakarta
    if (empty($elements)) {
        $sourceUsed = 'OpenStreetMap Nominatim API (Yogyakarta Bounded)';
        // Bounding box Kota Yogyakarta & sekitarnya (Sleman/Bantul urban)
        $jogjaMinLat = -7.86;
        $jogjaMaxLat = -7.70;
        $jogjaMinLng = 110.30;
        $jogjaMaxLng = 110.45;
        $viewbox = "{$jogjaMinLng},{$jogjaMaxLat},{$jogjaMaxLng},{$jogjaMinLat}";

        $queries = ['cafe Yogyakarta', 'coffee shop Yogyakarta', 'kedai kopi Yogyakarta', 'kopi Yogyakarta'];
        $seenIds = [];

        foreach ($queries as $q) {
            if (count($elements) >= $limit) {
                break;
            }
            $nomUrl = "https://nominatim.openstreetmap.org/search?q=" . urlencode($q)
                . "&format=jsonv2&addressdetails=1&bounded=1&viewbox={$viewbox}&limit=15";
            $ch = curl_init($nomUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 12,
                CURLOPT_USERAGENT => 'CoFi-LBS-Geospatial-App/1.0 (contact@cofi.cafe)',
            ]);
            $nomResp = curl_exec($ch);
            $nomCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($nomResp === false || $nomCode !== 200) {
                continue;
            }

            $nomData = json_decode($nomResp, true) ?: [];
            foreach ($nomData as $item) {
                $iLat = isset($item['lat']) ? (float) $item['lat'] : 0.0;
                $iLng = isset($item['lon']) ? (float) $item['lon'] : 0.0;
                // Pastikan koordinat benar-benar di dalam area Jogja
                if ($iLat < $jogjaMinLat || $iLat > $jogjaMaxLat || $iLng < $jogjaMinLng || $iLng > $jogjaMaxLng) {
                    continue;
                }
                $osmId = $item['osm_id'] ?? rand(100000, 999999);
                if (isset($seenIds[$osmId])) {
                    continue;
                }
                $seenIds[$osmId] = true;

                $itemName = $item['name'] ?? explode(',', (string) ($item['display_name'] ?? ''))[0];
                if (trim((string) $itemName) === '') {
                    continue;
                }
                $elements[] = [
                    'id' => $osmId,
                    'lat' => $iLat,
                    'lon' => $iLng,
                    'tags' => [
                        'name' => trim((string) $itemName),
                        'addr:street' => $item['address']['road'] ?? '',
                        'addr:city' => $item['address']['city'] ?? ($item['address']['county'] ?? 'Yogyakarta'),
                    ],
                ];
            }
        }
    }

    $checkStmt = $sqlConn->prepare("SELECT cafe_id FROM cafes WHERE LOWER(cafe_name) = LOWER(?) LIMIT 1");
    $insertCafeStmt = $sqlConn->prepare(
        "INSERT INTO cafes (cafe_name, cafe_email, latitude, longitude, cafe_description, price_min, price_max, price_avg, rating)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $insertCatStmt = $sqlConn->prepare("INSERT INTO cafe_categories (cafe_id, category_name) VALUES (?, ?)");

    $imported = 0;
    $skipped = 0;
    $importedNames = [];

    foreach ($elements as $el) {
        $tags = $el['tags'] ?? [];
        $name = trim((string) ($tags['name'] ?? ''));
        if ($name === '') {
            continue;
        }

        $cLat = $el['lat'] ?? ($el['center']['lat'] ?? null);
        $cLng = $el['lon'] ?? ($el['center']['lon'] ?? null);
        if (!$cLat || !$cLng) {
            continue;
        }

        // Deduplicate by cafe_name
        $checkStmt->bind_param("s", $name);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            $skipped++;
            continue;
        }

        $street = $tags['addr:street'] ?? '';
        $city = $tags['addr:city'] ?? 'Yogyakarta';
        $hours = $tags['opening_hours'] ?? '';
        $descParts = ["Data lokasi riil diimpor dari OpenStreetMap (OSM ID: {$el['id']})."];
        if ($street !== '') {
            $descParts[] = "Alamat: {$street}, {$city}.";
        }
        if ($hours !== '') {
            $descParts[] = "Jam buka: {$hours}.";
        }
        $desc = implode(' ', $descParts);

        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', $name));
        $email = ($slug !== '' ? substr($slug, 0, 20) : 'cafe') . '@osm.cofi.cafe';

        $priceMin = 15000.00;
        $priceMax = 45000.00;
        $priceAvg = 30000.00;
        $rating = round(4.0 + (mt_rand(0, 9) / 10), 1);
        $fLat = (float) $cLat;
        $fLng = (float) $cLng;

        $insertCafeStmt->bind_param(
            "ssddsdddd",
            $name,
            $email,
            $fLat,
            $fLng,
            $desc,
            $priceMin,
            $priceMax,
            $priceAvg,
            $rating
        );

        if ($insertCafeStmt->execute()) {
            $newCafeId = $sqlConn->insert_id;
            $cats = ['social space'];
            if (!empty($tags['internet_access']) && $tags['internet_access'] !== 'no') {
                $cats[] = 'productivity';
            }
            if (!empty($tags['outdoor_seating']) && $tags['outdoor_seating'] === 'yes') {
                $cats[] = 'outdoor seating';
            }
            if (!empty($tags['craft']) && $tags['craft'] === 'coffee_roaster') {
                $cats[] = 'roastery';
            }
            if (stripos($name, 'roast') !== false || stripos($name, 'kopi') !== false) {
                $cats[] = 'roastery';
            }
            $cats = array_unique($cats);

            foreach ($cats as $catName) {
                $insertCatStmt->bind_param("is", $newCafeId, $catName);
                $insertCatStmt->execute();
            }

            $imported++;
            $importedNames[] = $name;
        }
    }

    echo json_encode([
        'status' => 'ok',
        'source' => $sourceUsed,
        'total_found' => count($elements),
        'imported' => $imported,
        'skipped_duplicates' => $skipped,
        'imported_names' => $importedNames,
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
