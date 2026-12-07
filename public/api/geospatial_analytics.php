<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use Orions29\CofiCafe\Core\GeoIntelligence;

session_start();

try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->safeLoad();

    require_once __DIR__ . '/../../src/Core/database.php';

    if (!isset($sqlConn) || $sqlConn->connect_error) {
        throw new Exception("Koneksi Database Gagal: " . ($sqlConn->connect_error ?? "Credentials Error"));
    }

    // Handle POST: Log LBS Activity (Check-in, Route Request, Radius Search)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $rawBody = file_get_contents('php://input');
        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            $payload = $_POST;
        }

        $activityType = $payload['activity_type'] ?? 'checkin';
        $allowedTypes = ['checkin', 'route_request', 'radius_search'];
        if (!in_array($activityType, $allowedTypes, true)) {
            $activityType = 'checkin';
        }

        $userLat = isset($payload['user_lat']) ? (float) $payload['user_lat'] : 0.0;
        $userLng = isset($payload['user_lng']) ? (float) $payload['user_lng'] : 0.0;
        $cafeId = isset($payload['cafe_id']) && is_numeric($payload['cafe_id']) ? (int) $payload['cafe_id'] : null;
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
        $isGps = !empty($payload['is_gps']);

        $distanceKm = null;
        $withinGeofence = false;
        $geofenceRadiusKm = 0.5; // 500m geofence for verified LBS check-in
        $hasValidUserCoords = $userLat !== 0.0 && $userLng !== 0.0;

        if ($cafeId !== null && $hasValidUserCoords) {
            $stmt = $sqlConn->prepare("SELECT cafe_name, latitude, longitude FROM cafes WHERE cafe_id = ? LIMIT 1");
            $stmt->bind_param("i", $cafeId);
            $stmt->execute();
            $cafeRow = $stmt->get_result()->fetch_assoc();
            if ($cafeRow && !empty($cafeRow['latitude']) && !empty($cafeRow['longitude'])) {
                $distanceKm = GeoIntelligence::haversineDistance(
                    $userLat,
                    $userLng,
                    (float) $cafeRow['latitude'],
                    (float) $cafeRow['longitude']
                );
                $withinGeofence = $distanceKm <= $geofenceRadiusKm;
            }
        }

        // Check-in hanya sah bila koordinat valid, berasal dari GPS, dan di dalam geofence.
        $isCheckin = ($activityType === 'checkin');
        $verified = $isCheckin && $hasValidUserCoords && $isGps && $withinGeofence;
        $rejected = $isCheckin && !$verified;

        // Persist to spatial_activity_logs if table exists (graceful fallback if not migrated yet).
        // Check-in yang ditolak tidak disimpan agar tidak dihitung sebagai check-in sah.
        $persisted = false;
        $tableCheck = $sqlConn->query("SHOW TABLES LIKE 'spatial_activity_logs'");
        if (!$rejected && $tableCheck && $tableCheck->num_rows > 0) {
            $ins = $sqlConn->prepare(
                "INSERT INTO spatial_activity_logs (user_id, cafe_id, activity_type, user_lat, user_lng, distance_km)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $ins->bind_param("iisddd", $userId, $cafeId, $activityType, $userLat, $userLng, $distanceKm);
            $persisted = $ins->execute();
        }

        // Tolak check-in di luar geofence / tanpa GPS (HTTP 403, tidak dihitung sebagai check-in sah).
        if ($rejected) {
            if (!$hasValidUserCoords) {
                $reason = 'Lokasi Anda tidak valid. Aktifkan GPS terlebih dahulu.';
            } elseif (!$isGps) {
                $reason = 'Lokasi Anda berasal dari pin/default, bukan GPS. Gunakan "Gunakan GPS" untuk check-in.';
            } else {
                $reason = 'Anda berada ' . round($distanceKm, 2) . ' km dari cafe (maksimal ' . ($geofenceRadiusKm * 1000) . ' m).';
            }

            http_response_code(403);
            echo json_encode([
                'status' => 'rejected',
                'success' => false,
                'activity_type' => 'checkin',
                'distance_km' => $distanceKm !== null ? round($distanceKm, 3) : null,
                'geofence_radius_km' => $geofenceRadiusKm,
                'within_geofence' => $withinGeofence,
                'verified' => false,
                'persisted' => $persisted,
                'message' => 'Check-in ditolak. ' . $reason,
            ]);
            exit();
        }

        echo json_encode([
            'status' => 'ok',
            'success' => true,
            'activity_type' => $activityType,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 3) : null,
            'geofence_radius_km' => $geofenceRadiusKm,
            'within_geofence' => $withinGeofence,
            'verified' => $verified,
            'persisted' => $persisted,
            'message' => $isCheckin
                ? 'Check-in LBS terverifikasi! Anda berada di dalam radius geofence 500m.'
                : 'Aktivitas spasial tercatat.',
        ]);
        exit();
    }

    // Handle GET: Geospatial Intelligence Analytics & GeoJSON
    $userLat = isset($_GET['lat']) && is_numeric($_GET['lat']) ? (float) $_GET['lat'] : null;
    $userLng = isset($_GET['lng']) && is_numeric($_GET['lng']) ? (float) $_GET['lng'] : null;
    $format = isset($_GET['format']) ? strtolower(trim((string) $_GET['format'])) : 'analytics';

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
        $cats = !empty($row['categories']) ? array_map('trim', explode(',', $row['categories'])) : [];
        $cafes[] = [
            'id' => $row['cafe_id'],
            'name' => $row['cafe_name'],
            'lat' => (float) $row['latitude'],
            'lng' => (float) $row['longitude'],
            'rating' => (float) ($row['rating'] ?? 0),
            'price_min' => (float) ($row['price_min'] ?? 0),
            'price_max' => (float) ($row['price_max'] ?? 0),
            'price_avg' => (float) ($row['price_avg'] ?? 0),
            'desc' => substr(strip_tags((string) $row['cafe_description']), 0, 100) . '...',
            'image' => !empty($row['thumbnail']) ? $row['thumbnail'] : '/assets/img/default-cafe.png',
            'categories' => $cats,
        ];
    }

    if ($format === 'geojson') {
        echo json_encode(GeoIntelligence::toGeoJsonFeatureCollection($cafes, $userLat, $userLng));
        exit();
    }

    $analytics = GeoIntelligence::analyzeSpatialDistribution($cafes);
    $geojson = GeoIntelligence::toGeoJsonFeatureCollection($cafes, $userLat, $userLng);

    // Optional spatial activity log summary
    $activitySummary = [
        'total_logs' => 0,
        'checkins' => 0,
        'route_requests' => 0,
        'radius_searches' => 0,
        'table_ready' => false,
    ];
    $tableCheck = $sqlConn->query("SHOW TABLES LIKE 'spatial_activity_logs'");
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $activitySummary['table_ready'] = true;
        $agg = $sqlConn->query(
            "SELECT activity_type, COUNT(*) as cnt FROM spatial_activity_logs GROUP BY activity_type"
        );
        if ($agg) {
            while ($r = $agg->fetch_assoc()) {
                $activitySummary['total_logs'] += (int) $r['cnt'];
                if ($r['activity_type'] === 'checkin') {
                    $activitySummary['checkins'] = (int) $r['cnt'];
                } elseif ($r['activity_type'] === 'route_request') {
                    $activitySummary['route_requests'] = (int) $r['cnt'];
                } elseif ($r['activity_type'] === 'radius_search') {
                    $activitySummary['radius_searches'] = (int) $r['cnt'];
                }
            }
        }
    }

    echo json_encode([
        'analytics' => $analytics,
        'activity_summary' => $activitySummary,
        'geojson' => $geojson,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
