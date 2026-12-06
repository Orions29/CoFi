<?php
// Ngestrict MYSQL Biar kalau ada Error langsung ngeretrieve
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Ambil nilai environment dari $_ENV, $_SERVER, atau getenv().
// Ini bikin aplikasi tetap jalan baik saat pakai .env lokal maupun
// environment variable dari Docker/Compose.
$envValue = static function (string $key, mixed $default = null): mixed {
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return $_SERVER[$key];
    }

    $value = getenv($key);

    return ($value !== false && $value !== '') ? $value : $default;
};

$dbHost = $envValue('DB_HOST', '127.0.0.1');
$dbPort = (int) $envValue('DB_PORT', 3306);
$dbUser = $envValue('DB_USER', 'root');
$dbPass = $envValue('DB_PASS', '');
$dbName = $envValue('DB_SELECTED', 'cofi_cafe_db');

// Saat container database belum siap, coba lagi sebelum menyerah.
$maxAttempts = max(1, (int) $envValue('DB_CONNECT_ATTEMPTS', 1));

$sqlConn = null;
$lastConnectionError = null;

for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
    try {
        $sqlConn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
        $sqlConn->set_charset('utf8mb4');
        break;
    } catch (\Throwable $th) {
        $lastConnectionError = $th;
        $sqlConn = null;

        error_log(sprintf(
            'SQLConnector - attempt %d/%d failed: %s %s',
            $attempt,
            $maxAttempts,
            $th->getMessage(),
            date('d-m-Y H:i:s')
        ));

        if ($attempt < $maxAttempts) {
            sleep(1);
        }
    }
}

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'db_connect_failed',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
    error_log('SQLConnector - ' . ($lastConnectionError?->getMessage() ?? 'Unknown error') . ' ' . date('d-m-Y H:i:s'));
}
