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

    $mapboxToken = $_ENV['MAPBOX_API'] ?? '';
    // Yogyakarta bounding box
    $minLat = -7.86;
    $maxLat = -7.70;
    $minLng = 110.30;
    $maxLng = 110.45;
    $bbox = "{$minLng},{$minLat},{$maxLng},{$maxLat}";
    $proximity = "110.366857,-7.783231";

    $candidates = [];
    $seenCoords = [];

    $addCandidate = function (string $name, float $lat, float $lng, string $address, string $sourceTag) use (&$candidates, &$seenCoords, $minLat, $maxLat, $minLng, $maxLng) {
        $name = trim($name);
        if ($name === '' || $lat < $minLat || $lat > $maxLat || $lng < $minLng || $lng > $maxLng) {
            return;
        }
        $key = strtolower($name);
        if (isset($seenCoords[$key])) {
            return;
        }
        $seenCoords[$key] = true;
        $candidates[] = [
            'name' => $name,
            'lat' => $lat,
            'lng' => $lng,
            'address' => $address,
            'source' => $sourceTag,
        ];
    };

    // 1. Mapbox Search Box API (Category & Forward Search bounded to Jogja)
    if ($mapboxToken !== '' && str_starts_with($mapboxToken, 'pk.')) {
        $mapboxUrls = [
            "https://api.mapbox.com/search/searchbox/v1/category/cafe?access_token={$mapboxToken}&language=id&limit=25&bbox={$bbox}&proximity={$proximity}",
            "https://api.mapbox.com/search/searchbox/v1/category/coffee_shop?access_token={$mapboxToken}&language=id&limit=25&bbox={$bbox}&proximity={$proximity}",
            "https://api.mapbox.com/search/searchbox/v1/forward?q=" . urlencode("coffee") . "&types=poi&access_token={$mapboxToken}&language=id&limit=10&bbox={$bbox}&proximity={$proximity}",
            "https://api.mapbox.com/search/searchbox/v1/forward?q=" . urlencode("kopi") . "&types=poi&access_token={$mapboxToken}&language=id&limit=10&bbox={$bbox}&proximity={$proximity}",
        ];

        foreach ($mapboxUrls as $url) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 12,
                CURLOPT_USERAGENT => 'CoFi-LBS-Geospatial-App/1.0',
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($resp !== false && $code === 200) {
                $json = json_decode($resp, true);
                foreach (($json['features'] ?? []) as $feat) {
                    $coords = $feat['geometry']['coordinates'] ?? [];
                    $props = $feat['properties'] ?? [];
                    if (count($coords) === 2 && !empty($props['name'])) {
                        $addr = $props['full_address'] ?? ($props['place_formatted'] ?? 'Yogyakarta');
                        $addCandidate((string) $props['name'], (float) $coords[1], (float) $coords[0], (string) $addr, 'Mapbox Search Box API');
                    }
                }
            }
        }
    }

    // 2. Expanded OpenStreetMap Nominatim queries across Jogja neighborhoods
    $viewbox = "{$minLng},{$maxLat},{$maxLng},{$minLat}";
    $osmQueries = [
        'cafe Sleman Yogyakarta',
        'kopi Seturan Yogyakarta',
        'kopi Gejayan Yogyakarta',
        'kopi Jakal Yogyakarta',
        'cafe Prawirotaman Yogyakarta',
        'cafe Kotabaru Yogyakarta',
        'kopi Tugu Yogyakarta',
        'coffee Bantul Yogyakarta',
        'roastery Yogyakarta',
        'espresso Yogyakarta',
    ];

    foreach ($osmQueries as $q) {
        $nomUrl = "https://nominatim.openstreetmap.org/search?q=" . urlencode($q)
            . "&format=jsonv2&addressdetails=1&bounded=1&viewbox={$viewbox}&limit=15";
        $ch = curl_init($nomUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'CoFi-LBS-Geospatial-App/1.0 (contact@cofi.cafe)',
        ]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($resp !== false && $code === 200) {
            $items = json_decode($resp, true) ?: [];
            foreach ($items as $item) {
                $iLat = isset($item['lat']) ? (float) $item['lat'] : 0.0;
                $iLng = isset($item['lon']) ? (float) $item['lon'] : 0.0;
                $itemName = $item['name'] ?? explode(',', (string) ($item['display_name'] ?? ''))[0];
                $addr = $item['address']['road'] ?? ($item['display_name'] ?? 'Yogyakarta');
                $addCandidate((string) $itemName, $iLat, $iLng, (string) $addr, 'OpenStreetMap Nominatim');
            }
        }
        // Respect Nominatim 1 req/sec courtesy delay lightly
        usleep(300000);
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

    foreach ($candidates as $c) {
        $checkStmt->bind_param("s", $c['name']);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            $skipped++;
            continue;
        }

        $desc = "Lokasi riil di Yogyakarta (Sumber: {$c['source']}). Alamat: {$c['address']}.";
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', $c['name']));
        $email = ($slug !== '' ? substr($slug, 0, 20) : 'cafe') . '@jogja.cofi.cafe';
        $priceMin = 15000.00;
        $priceMax = 45000.00;
        $priceAvg = 30000.00;
        $rating = round(4.0 + (mt_rand(0, 9) / 10), 1);

        $insertCafeStmt->bind_param(
            "ssddsdddd",
            $c['name'],
            $email,
            $c['lat'],
            $c['lng'],
            $desc,
            $priceMin,
            $priceMax,
            $priceAvg,
            $rating
        );

        if ($insertCafeStmt->execute()) {
            $newId = $sqlConn->insert_id;
            $cats = ['social space'];
            if (stripos($c['name'], 'roast') !== false || stripos($c['name'], 'kopi') !== false) {
                $cats[] = 'roastery';
            }
            if (stripos($c['name'], 'space') !== false || stripos($c['name'], 'work') !== false || stripos($c['name'], 'coffee') !== false) {
                $cats[] = 'productivity';
            }
            foreach (array_unique($cats) as $catName) {
                $insertCatStmt->bind_param("is", $newId, $catName);
                $insertCatStmt->execute();
            }
            $imported++;
            $importedNames[] = $c['name'];
        }
    }

    $totalInDb = (int) $sqlConn->query("SELECT COUNT(*) FROM cafes")->fetch_row()[0];

    echo json_encode([
        'status' => 'ok',
        'candidates_found' => count($candidates),
        'newly_imported' => $imported,
        'skipped_duplicates' => $skipped,
        'total_cafes_in_db' => $totalInDb,
        'sample_imported' => array_slice($importedNames, 0, 25),
    ], JSON_PRETTY_PRINT) . PHP_EOL;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]) . PHP_EOL;
}
