<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../vendor/autoload.php';

use Orions29\CofiCafe\Core\GeoIntelligence;

try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->safeLoad();

    require_once __DIR__ . "/../src/Core/database.php";

    if (!isset($sqlConn) || $sqlConn->connect_error) {
        throw new Exception("Koneksi Database Gagal: " . ($sqlConn->connect_error ?? "Credentials Error"));
    }

    // Optional Location-Based Service (LBS) parameters
    $userLat = isset($_GET['lat']) && is_numeric($_GET['lat']) ? (float) $_GET['lat'] : null;
    $userLng = isset($_GET['lng']) && is_numeric($_GET['lng']) ? (float) $_GET['lng'] : null;
    $radiusKm = isset($_GET['radius']) && is_numeric($_GET['radius']) && (float) $_GET['radius'] > 0
        ? (float) $_GET['radius']
        : null;
    $categoryFilter = isset($_GET['category']) ? strtolower(trim((string) $_GET['category'])) : '';
    $minRating = isset($_GET['min_rating']) && is_numeric($_GET['min_rating']) ? (float) $_GET['min_rating'] : 0.0;
    $format = isset($_GET['format']) ? strtolower(trim((string) $_GET['format'])) : 'json';

    $sql = "SELECT 
                c.cafe_id, 
                c.cafe_name, 
                c.latitude, 
                c.longitude, 
                c.rating,
                c.price_min,
                c.price_max,
                c.price_avg,
                c.cafe_description,
                (SELECT file_path FROM cafe_photos cp WHERE cp.cafe_id = c.cafe_id LIMIT 1) as thumbnail,
                (SELECT GROUP_CONCAT(category_name) FROM cafe_categories cc WHERE cc.cafe_id = c.cafe_id) as categories
            FROM cafes c";

    $result = $sqlConn->query($sql);

    if (!$result) {
        throw new Exception("Query Error: " . $sqlConn->error);
    }

    $cafes = [];

    while ($row = $result->fetch_assoc()) {
        $lat = (float) $row['latitude'];
        $lng = (float) $row['longitude'];
        $rating = (float) ($row['rating'] ?? 0);

        if ($rating < $minRating) {
            continue;
        }

        if (!empty($row['thumbnail'])) {
            $img = $row['thumbnail'];
        } elseif (!empty($_ENV['MAPBOX_API']) && str_starts_with($_ENV['MAPBOX_API'], 'pk.') && $lat !== 0.0 && $lng !== 0.0) {
            $token = $_ENV['MAPBOX_API'];
            $img = "https://api.mapbox.com/styles/v1/mapbox/satellite-streets-v12/static/pin-l-cafe+305669({$lng},{$lat})/{$lng},{$lat},16.5,0/600x320?access_token={$token}";
        } else {
            $img = '/assets/img/Cofi.png';
        }
        $cats = !empty($row['categories']) ? array_map('trim', explode(',', $row['categories'])) : [];

        if ($categoryFilter !== '' && $categoryFilter !== 'all') {
            $lowerCats = array_map('strtolower', $cats);
            if (!in_array($categoryFilter, $lowerCats, true)) {
                continue;
            }
        }

        $cafeItem = [
            'id' => $row['cafe_id'],
            'name' => $row['cafe_name'],
            'lat' => $lat,
            'lng' => $lng,
            'rating' => $rating,
            'price_min' => (float) ($row['price_min'] ?? 0),
            'price_max' => (float) ($row['price_max'] ?? 0),
            'price_avg' => (float) ($row['price_avg'] ?? 0),
            'desc' => substr(strip_tags((string) $row['cafe_description']), 0, 100) . '...',
            'image' => $img,
            'categories' => $cats,
        ];

        // Compute LBS proximity metrics if user coordinates are supplied
        if ($userLat !== null && $userLng !== null && $lat !== 0.0 && $lng !== 0.0) {
            $distanceKm = GeoIntelligence::haversineDistance($userLat, $userLng, $lat, $lng);
            if ($radiusKm !== null && $distanceKm > $radiusKm) {
                continue;
            }
            $bearingDeg = GeoIntelligence::bearing($userLat, $userLng, $lat, $lng);
            $cafeItem['distance_km'] = round($distanceKm, 2);
            $cafeItem['distance_m'] = (int) round($distanceKm * 1000);
            $cafeItem['bearing_deg'] = round($bearingDeg, 1);
            $cafeItem['direction'] = GeoIntelligence::compassDirection($bearingDeg);
            $cafeItem['eta_walking_min'] = GeoIntelligence::estimateTravelTime($distanceKm, 'walking');
            $cafeItem['eta_driving_min'] = GeoIntelligence::estimateTravelTime($distanceKm, 'driving');
        }

        $cafes[] = $cafeItem;
    }

    // Sort by nearest cafe when user coordinates are provided
    if ($userLat !== null && $userLng !== null) {
        usort($cafes, function ($a, $b) {
            return ($a['distance_km'] ?? INF) <=> ($b['distance_km'] ?? INF);
        });
    }

    if ($format === 'geojson') {
        echo json_encode(GeoIntelligence::toGeoJsonFeatureCollection($cafes, $userLat, $userLng));
    } else {
        echo json_encode($cafes);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
