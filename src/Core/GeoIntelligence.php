<?php

namespace Orions29\CofiCafe\Core;

/**
 * Geospatial Intelligence & Location-Based Service (LBS) Engine.
 * Provides Haversine proximity calculations, bearing, ETA estimation,
 * spatial density grid analysis, nearest-neighbor intelligence, and GeoJSON export.
 */
class GeoIntelligence
{
    public const EARTH_RADIUS_KM = 6371.0;

    /**
     * Calculate great-circle distance between two coordinates using the Haversine formula.
     *
     * @return float Distance in kilometers
     */
    public static function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_KM * $c;
    }

    /**
     * Calculate initial bearing (azimuth) from point 1 to point 2 in degrees [0, 360).
     */
    public static function bearing(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $dLon = deg2rad($lon2 - $lon1);

        $y = sin($dLon) * cos($lat2Rad);
        $x = cos($lat1Rad) * sin($lat2Rad) - sin($lat1Rad) * cos($lat2Rad) * cos($dLon);
        $brng = rad2deg(atan2($y, $x));

        return fmod(($brng + 360.0), 360.0);
    }

    /**
     * Convert bearing degrees to 8-point compass direction.
     */
    public static function compassDirection(float $bearing): string
    {
        $dirs = ['Utara (N)', 'Timur Laut (NE)', 'Timur (E)', 'Tenggara (SE)', 'Selatan (S)', 'Barat Daya (SW)', 'Barat (W)', 'Barat Laut (NW)'];
        $idx = (int) round($bearing / 45) % 8;
        return $dirs[$idx];
    }

    /**
     * Estimate urban travel time in minutes based on distance and transport mode.
     */
    public static function estimateTravelTime(float $distanceKm, string $mode = 'driving'): int
    {
        $speedsKmh = [
            'walking' => 4.8,
            'cycling' => 15.0,
            'driving' => 28.0,
        ];
        $speed = $speedsKmh[$mode] ?? $speedsKmh['driving'];
        // Apply 1.25x urban road tortuosity factor over straight-line Haversine distance
        $roadDistance = $distanceKm * 1.25;
        return max(1, (int) ceil(($roadDistance / $speed) * 60));
    }

    /**
     * Compute geographic centroid of valid points.
     *
     * @param array<int, array{lat: float, lng: float}> $points
     * @return array{lat: float, lng: float}|null
     */
    public static function computeCentroid(array $points): ?array
    {
        $valid = array_values(array_filter($points, fn($p) => !empty($p['lat']) && !empty($p['lng'])));
        $count = count($valid);
        if ($count === 0) {
            return null;
        }

        $sumLat = 0.0;
        $sumLng = 0.0;
        foreach ($valid as $p) {
            $sumLat += (float) $p['lat'];
            $sumLng += (float) $p['lng'];
        }

        return [
            'lat' => round($sumLat / $count, 6),
            'lng' => round($sumLng / $count, 6),
        ];
    }

    /**
     * Analyze spatial distribution, nearest-neighbor metrics, density grid hotspots,
     * and underserved opportunity zones.
     *
     * @param array<int, array<string, mixed>> $cafes
     * @return array<string, mixed>
     */
    public static function analyzeSpatialDistribution(array $cafes): array
    {
        $validCafes = array_values(array_filter($cafes, function ($c) {
            return isset($c['lat'], $c['lng']) && (float) $c['lat'] !== 0.0 && (float) $c['lng'] !== 0.0;
        }));

        $count = count($validCafes);
        if ($count === 0) {
            return [
                'total_geotagged' => 0,
                'centroid' => null,
                'bbox' => null,
                'avg_nearest_neighbor_km' => 0,
                'closest_pair' => null,
                'most_isolated' => null,
                'grid_zones' => [],
                'category_stats' => [],
                'hotspot_summary' => 'Belum ada data cafe yang memiliki koordinat valid.',
            ];
        }

        $lats = array_column($validCafes, 'lat');
        $lngs = array_column($validCafes, 'lng');
        $minLat = min($lats);
        $maxLat = max($lats);
        $minLng = min($lngs);
        $maxLng = max($lngs);

        $centroid = self::computeCentroid($validCafes);

        // Nearest-neighbor analysis
        $nnDistances = [];
        $closestPair = null;
        $minPairDist = INF;
        $mostIsolated = null;
        $maxNnDist = -1.0;

        for ($i = 0; $i < $count; $i++) {
            $nearestDist = INF;
            $nearestName = null;

            for ($j = 0; $j < $count; $j++) {
                if ($i === $j) {
                    continue;
                }
                $d = self::haversineDistance(
                    (float) $validCafes[$i]['lat'],
                    (float) $validCafes[$i]['lng'],
                    (float) $validCafes[$j]['lat'],
                    (float) $validCafes[$j]['lng']
                );
                if ($d < $nearestDist) {
                    $nearestDist = $d;
                    $nearestName = $validCafes[$j]['name'];
                }
                if ($d < $minPairDist) {
                    $minPairDist = $d;
                    $closestPair = [
                        'cafe_a' => $validCafes[$i]['name'],
                        'cafe_b' => $validCafes[$j]['name'],
                        'distance_km' => round($d, 3),
                    ];
                }
            }

            if ($count > 1 && $nearestDist < INF) {
                $nnDistances[] = $nearestDist;
                if ($nearestDist > $maxNnDist) {
                    $maxNnDist = $nearestDist;
                    $mostIsolated = [
                        'name' => $validCafes[$i]['name'],
                        'nearest_neighbor' => $nearestName,
                        'distance_km' => round($nearestDist, 3),
                    ];
                }
            }
        }

        $avgNn = count($nnDistances) > 0 ? round(array_sum($nnDistances) / count($nnDistances), 3) : 0.0;

        // Spatial Grid Density Analysis (4x4 quadrants across bounding box)
        $gridSize = 4;
        $latSpan = max(0.01, $maxLat - $minLat);
        $lngSpan = max(0.01, $maxLng - $minLng);
        $latStep = $latSpan / $gridSize;
        $lngStep = $lngSpan / $gridSize;

        $gridZones = [];
        for ($r = 0; $r < $gridSize; $r++) {
            for ($c = 0; $c < $gridSize; $c++) {
                $cellMinLat = $minLat + ($r * $latStep);
                $cellMaxLat = $cellMinLat + $latStep;
                $cellMinLng = $minLng + ($c * $lngStep);
                $cellMaxLng = $cellMinLng + $lngStep;

                $cellCount = 0;
                $ratingSum = 0.0;
                foreach ($validCafes as $cafe) {
                    $clat = (float) $cafe['lat'];
                    $clng = (float) $cafe['lng'];
                    $inLat = $clat >= $cellMinLat && ($r === $gridSize - 1 ? $clat <= $cellMaxLat : $clat < $cellMaxLat);
                    $inLng = $clng >= $cellMinLng && ($c === $gridSize - 1 ? $clng <= $cellMaxLng : $clng < $cellMaxLng);
                    if ($inLat && $inLng) {
                        $cellCount++;
                        $ratingSum += (float) ($cafe['rating'] ?? 0);
                    }
                }

                $zoneStatus = 'Underserved (Opportunity)';
                if ($cellCount >= 3) {
                    $zoneStatus = 'High-Density Hotspot';
                } elseif ($cellCount >= 1) {
                    $zoneStatus = 'Moderate Coverage';
                }

                $gridZones[] = [
                    'zone_id' => "Z-" . ($r + 1) . "-" . ($c + 1),
                    'center_lat' => round(($cellMinLat + $cellMaxLat) / 2, 6),
                    'center_lng' => round(($cellMinLng + $cellMaxLng) / 2, 6),
                    'bounds' => [
                        [$cellMinLng, $cellMinLat],
                        [$cellMaxLng, $cellMaxLat],
                    ],
                    'cafe_count' => $cellCount,
                    'avg_rating' => $cellCount > 0 ? round($ratingSum / $cellCount, 2) : 0,
                    'status' => $zoneStatus,
                ];
            }
        }

        // Category spatial distribution
        $categoryStats = [];
        foreach ($validCafes as $cafe) {
            foreach (($cafe['categories'] ?? []) as $cat) {
                $catKey = strtolower(trim($cat));
                if ($catKey === '') {
                    continue;
                }
                if (!isset($categoryStats[$catKey])) {
                    $categoryStats[$catKey] = ['category' => $catKey, 'count' => 0, 'avg_rating' => 0.0, 'rating_sum' => 0.0];
                }
                $categoryStats[$catKey]['count']++;
                $categoryStats[$catKey]['rating_sum'] += (float) ($cafe['rating'] ?? 0);
            }
        }
        foreach ($categoryStats as &$cs) {
            $cs['avg_rating'] = $cs['count'] > 0 ? round($cs['rating_sum'] / $cs['count'], 2) : 0;
            unset($cs['rating_sum']);
        }
        unset($cs);
        usort($categoryStats, fn($a, $b) => $b['count'] <=> $a['count']);

        $hotspotCount = count(array_filter($gridZones, fn($z) => $z['status'] === 'High-Density Hotspot'));
        $opportunityCount = count(array_filter($gridZones, fn($z) => $z['status'] === 'Underserved (Opportunity)'));

        return [
            'total_geotagged' => $count,
            'centroid' => $centroid,
            'bbox' => [
                'min_lat' => round($minLat, 6),
                'max_lat' => round($maxLat, 6),
                'min_lng' => round($minLng, 6),
                'max_lng' => round($maxLng, 6),
            ],
            'avg_nearest_neighbor_km' => $avgNn,
            'closest_pair' => $closestPair,
            'most_isolated' => $mostIsolated,
            'grid_zones' => $gridZones,
            'category_stats' => array_values($categoryStats),
            'hotspot_summary' => "{$hotspotCount} zona hotspot teridentifikasi & {$opportunityCount} zona potensial (underserved) untuk ekspansi.",
        ];
    }

    /**
     * Export cafes as an RFC 7946 GeoJSON FeatureCollection.
     *
     * @param array<int, array<string, mixed>> $cafes
     * @return array<string, mixed>
     */
    public static function toGeoJsonFeatureCollection(array $cafes, ?float $userLat = null, ?float $userLng = null): array
    {
        $features = [];
        foreach ($cafes as $cafe) {
            $lat = (float) ($cafe['lat'] ?? 0);
            $lng = (float) ($cafe['lng'] ?? 0);
            if ($lat === 0.0 || $lng === 0.0) {
                continue;
            }

            $props = [
                'id' => $cafe['id'],
                'name' => $cafe['name'],
                'rating' => (float) ($cafe['rating'] ?? 0),
                'price_min' => (float) ($cafe['price_min'] ?? 0),
                'price_max' => (float) ($cafe['price_max'] ?? 0),
                'price_avg' => (float) ($cafe['price_avg'] ?? 0),
                'categories' => $cafe['categories'] ?? [],
                'image' => $cafe['image'] ?? '/assets/img/default-cafe.png',
                'desc' => $cafe['desc'] ?? '',
            ];

            if ($userLat !== null && $userLng !== null) {
                $dist = self::haversineDistance($userLat, $userLng, $lat, $lng);
                $brng = self::bearing($userLat, $userLng, $lat, $lng);
                $props['distance_km'] = round($dist, 2);
                $props['distance_m'] = (int) round($dist * 1000);
                $props['bearing_deg'] = round($brng, 1);
                $props['direction'] = self::compassDirection($brng);
                $props['eta_walking_min'] = self::estimateTravelTime($dist, 'walking');
                $props['eta_driving_min'] = self::estimateTravelTime($dist, 'driving');
            }

            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [$lng, $lat],
                ],
                'properties' => $props,
            ];
        }

        return [
            'type' => 'FeatureCollection',
            'features' => $features,
        ];
    }
}
