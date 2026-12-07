<?php
/**
 * Konversi link Google Maps menjadi koordinat latitude/longitude.
 *
 * Mendukung link panjang (mengandung @lat,lng / !3d...!4d...) maupun
 * link pendek seperti maps.app.goo.gl / goo.gl yang perlu di-resolve
 * redirect-nya terlebih dahulu.
 */

declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../../src/Core/auth.php';

function gmaps_respond(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if (!cofi_is_admin()) {
    gmaps_respond([
        'ok' => false,
        'error' => 'Akses ditolak. Silakan login sebagai admin.',
    ], 403);
}

/**
 * Domain yang boleh diakses server. Redirect dari short link juga harus
 * tetap berada di daftar ini supaya endpoint tidak dipakai untuk SSRF.
 */
function gmaps_host_allowed(string $host): bool
{
    $host = strtolower(rtrim($host, '.'));

    $allowed = [
        'google.com',
        'google.co.id',
        'googleapis.com',
        'goo.gl',
        'g.co',
    ];

    foreach ($allowed as $domain) {
        if ($host === $domain || str_ends_with($host, '.' . $domain)) {
            return true;
        }
    }

    return false;
}

function gmaps_normalize_url(string $url): ?string
{
    $url = trim($url);
    if ($url === '') {
        return null;
    }

    if (str_starts_with($url, '//')) {
        $url = 'https:' . $url;
    } elseif (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }

    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }

    $parts = parse_url($url);
    if (!is_array($parts) || empty($parts['host'])) {
        return null;
    }

    if (!in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
        return null;
    }

    if (!gmaps_host_allowed($parts['host'])) {
        return null;
    }

    return $url;
}

/**
 * Ambil pasangan koordinat dari sebuah URL/teks.
 * Prioritas: !3d/!4d (titik place) > @lat,lng > query string.
 */
function gmaps_extract_coordinates(string $text): ?array
{
    $text = rawurldecode($text);

    $patterns = [
        // Titik place yang paling presisi, mis. ...!3d-7.7829!4d110.3671...
        '/!3d(-?\d{1,3}(?:\.\d+)?)!4d(-?\d{1,3}(?:\.\d+)?)/i',
        // Titik tengah peta, mis. /@-7.7829,110.3671,17z
        '/@(-?\d{1,3}(?:\.\d+)?),(-?\d{1,3}(?:\.\d+)?)/',
        // Format /place/-7.7829,110.3671
        '#/place/(-?\d{1,3}(?:\.\d+)?),(-?\d{1,3}(?:\.\d+)?)#',
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $text, $matches)) {
            $lat = (float) $matches[1];
            $lng = (float) $matches[2];

            if (abs($lat) <= 90 && abs($lng) <= 180) {
                return ['lat' => $lat, 'lng' => $lng];
            }
        }
    }

    // Parameter query yang lazim menyimpan koordinat.
    $parts = parse_url($text);
    if (is_array($parts) && !empty($parts['query'])) {
        parse_str($parts['query'], $query);

        foreach (['q', 'query', 'll', 'center', 'daddr', 'saddr', 'destination', 'origin'] as $key) {
            if (empty($query[$key]) || !is_string($query[$key])) {
                continue;
            }

            if (preg_match('/^\s*(-?\d{1,3}(?:\.\d+)?)\s*[,\s]\s*(-?\d{1,3}(?:\.\d+)?)/', $query[$key], $matches)) {
                $lat = (float) $matches[1];
                $lng = (float) $matches[2];

                if (abs($lat) <= 90 && abs($lng) <= 180) {
                    return ['lat' => $lat, 'lng' => $lng];
                }
            }
        }
    }

    return null;
}

function gmaps_absolute_url(string $base, string $location): string
{
    if (preg_match('#^https?://#i', $location)) {
        return $location;
    }

    $baseParts = parse_url($base);
    if (!is_array($baseParts) || empty($baseParts['host'])) {
        return $location;
    }

    $scheme = $baseParts['scheme'] ?? 'https';
    $host = $baseParts['host'];
    $port = isset($baseParts['port']) ? ':' . $baseParts['port'] : '';

    if (str_starts_with($location, '//')) {
        return $scheme . ':' . $location;
    }

    if (str_starts_with($location, '/')) {
        return $scheme . '://' . $host . $port . $location;
    }

    $path = $baseParts['path'] ?? '/';
    $directory = substr($path, 0, (int) strrpos($path, '/') + 1) ?: '/';

    return $scheme . '://' . $host . $port . $directory . $location;
}

/**
 * Cari file CA bundle yang bisa dipakai untuk verifikasi TLS.
 * Ini penting di Windows/XAMPP yang biasanya belum mengatur curl.cainfo.
 */
function gmaps_ca_bundle(): ?string
{
    $candidates = [
        (string) ini_get('curl.cainfo'),
        (string) ini_get('openssl.cafile'),
        dirname(__DIR__, 2) . '/src/Core/cacert.pem',
    ];

    foreach ($candidates as $candidate) {
        if ($candidate !== '' && is_file($candidate)) {
            return $candidate;
        }
    }

    return null;
}

/**
 * Satu request HTTP tanpa otomatis follow redirect, supaya setiap tujuan
 * redirect bisa divalidasi host-nya lebih dulu.
 */
function gmaps_http_get(string $url): array
{
    $caBundle = gmaps_ca_bundle();

    if (function_exists('curl_init')) {
        $handle = curl_init($url);
        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; CoFi-MapsLinkResolver/1.0)',
            CURLOPT_HTTPHEADER => ['Accept: text/html,application/xhtml+xml'],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        if ($caBundle !== null) {
            curl_setopt($handle, CURLOPT_CAINFO, $caBundle);
        }

        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $location = curl_getinfo($handle, CURLINFO_REDIRECT_URL);
        curl_close($handle);

        if ($body === false) {
            return ['error' => 'Gagal menghubungi Google Maps.'];
        }

        return [
            'body' => (string) $body,
            'status' => $status,
            'location' => $location ?: null,
        ];
    }

    if (!filter_var(ini_get('allow_url_fopen'), FILTER_VALIDATE_BOOLEAN)) {
        return ['error' => 'Server tidak mengizinkan request keluar (allow_url_fopen off).'];
    }

    $sslOptions = [
        'verify_peer' => true,
        'verify_peer_name' => true,
    ];

    if ($caBundle !== null) {
        $sslOptions['cafile'] = $caBundle;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: Mozilla/5.0 (compatible; CoFi-MapsLinkResolver/1.0)\r\n"
                . "Accept: text/html,application/xhtml+xml\r\n",
            'follow_location' => 0,
            'max_redirects' => 1,
            'ignore_errors' => true,
            'timeout' => 10,
        ],
        'ssl' => $sslOptions,
    ]);

    $http_response_header = [];
    $body = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];

    if ($body === false && empty($headers)) {
        return ['error' => 'Gagal menghubungi Google Maps.'];
    }

    $status = 0;
    $location = null;

    foreach ($headers as $header) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#i', $header, $matches)) {
            $status = (int) $matches[1];
        } elseif (stripos($header, 'location:') === 0) {
            $location = trim(substr($header, 9));
        }
    }

    return [
        'body' => (string) $body,
        'status' => $status,
        'location' => $location,
    ];
}

$rawUrl = isset($_GET['url']) && is_string($_GET['url']) ? trim($_GET['url']) : '';

if ($rawUrl === '') {
    gmaps_respond(['ok' => false, 'error' => 'Link Google Maps belum diisi.'], 400);
}

if (strlen($rawUrl) > 4096) {
    gmaps_respond(['ok' => false, 'error' => 'Link terlalu panjang.'], 400);
}

$url = gmaps_normalize_url($rawUrl);
if ($url === null) {
    gmaps_respond([
        'ok' => false,
        'error' => 'Link tidak valid. Gunakan link dari Google Maps (google.com atau maps.app.goo.gl).',
    ], 400);
}

// Sebagian besar link panjang sudah mengandung koordinat, tidak perlu fetch.
$coordinates = gmaps_extract_coordinates($url);
$resolvedUrl = $url;

if ($coordinates === null) {
    // Link pendek / link place tanpa koordinat: ikuti redirect secara manual.
    $currentUrl = $url;
    $body = '';

    for ($hop = 0; $hop < 6; $hop++) {
        $result = gmaps_http_get($currentUrl);
        if (isset($result['error'])) {
            gmaps_respond(['ok' => false, 'error' => $result['error']], 502);
        }

        $status = (int) ($result['status'] ?? 0);
        $location = $result['location'] ?? null;
        $body = (string) ($result['body'] ?? '');

        if ($location && in_array($status, [301, 302, 303, 307, 308], true)) {
            $nextUrl = gmaps_absolute_url($currentUrl, (string) $location);
            $validatedNext = gmaps_normalize_url($nextUrl);

            if ($validatedNext === null) {
                gmaps_respond([
                    'ok' => false,
                    'error' => 'Redirect Google Maps mengarah ke alamat yang tidak diizinkan.',
                ], 400);
            }

            $currentUrl = $validatedNext;
            $resolvedUrl = $currentUrl;

            // Coba ambil koordinat dari URL redirect tanpa request tambahan.
            $coordinates = gmaps_extract_coordinates($currentUrl);
            if ($coordinates !== null) {
                break;
            }

            continue;
        }

        break;
    }

    // Fallback terakhir: beberapa halaman menyimpan koordinat di HTML-nya.
    if ($coordinates === null && $body !== '') {
        $coordinates = gmaps_extract_coordinates($body);
    }
}

if ($coordinates === null) {
    gmaps_respond([
        'ok' => false,
        'error' => 'Koordinat tidak ditemukan di link tersebut. Coba buka link di Google Maps, lalu salin URL dari address bar (link yang mengandung @lat,lng).',
    ], 422);
}

gmaps_respond([
    'ok' => true,
    'lat' => $coordinates['lat'],
    'lng' => $coordinates['lng'],
    'resolved_url' => $resolvedUrl,
]);
