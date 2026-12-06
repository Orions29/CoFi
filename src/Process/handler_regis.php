<?php
require_once __DIR__ . "/../Core/database.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'regis_attempt') {
    $_SESSION['alert'][] = [
        'type' => 'ngapain_ini',
        'message' => 'Iso Mbobol Post cah!!'
    ];
    header("Location: /register");
    exit();
}

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'regis_failed',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
    header("Location: /register");
    exit();
}

$username = trim((string) ($_POST['usernameRegis'] ?? ''));
$email = trim((string) ($_POST['userEmailRegis'] ?? ''));
$password = (string) ($_POST['passwordRegis'] ?? '');
$fullName = trim((string) ($_POST['fullNameRegis'] ?? ''));
$birth = (string) ($_POST['birthRegis'] ?? '');
$job = (string) ($_POST['jobRegis'] ?? '');
$postedToken = (string) ($_POST['regis_token_attempt'] ?? '');
$sessionToken = (string) ($_SESSION['regis_token'] ?? '');

if ($sessionToken === '' || $postedToken === '' || !hash_equals($sessionToken, $postedToken)) {
    error_log("TokenViolation_regis - " . date('d-m-Y H:i:s'));
    $_SESSION['alert'][] = [
        'type' => 'security_alert',
        'message' => 'Token keamanan tidak valid. Silakan coba lagi.'
    ];
    header("Location: /register");
    exit();
}

if ($username === '' || $email === '' || $password === '' || $fullName === '' || $birth === '') {
    $_SESSION['alert'][] = [
        'type' => 'regis_failed',
        'message' => 'Semua data wajib diisi.'
    ];
    header("Location: /register");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['alert'][] = [
        'type' => 'regis_failed',
        'message' => 'Format email tidak valid.'
    ];
    header("Location: /register");
    exit();
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth)) {
    $_SESSION['alert'][] = [
        'type' => 'regis_failed',
        'message' => 'Format tanggal lahir tidak valid.'
    ];
    header("Location: /register");
    exit();
}

$stmt = null;
$stmtInsertUser = null;
$stmtInsertDetails = null;
$redirectTo = '/register';

try {
    // Nama tabel lowercase supaya kompatibel dengan MariaDB di Linux.
    $stmt = $sqlConn->prepare("SELECT username FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['alert'][] = [
            'type' => 'regis_failed',
            'message' => 'Username sudah dipakai, cari yang lain ya.'
        ];
        $stmt->close();
        $stmt = null;
        header("Location: /register");
        exit();
    }
    $stmt->close();
    $stmt = null;

    $sqlConn->begin_transaction();

    $stmtInsertUser = $sqlConn->prepare(
        "INSERT INTO users (username, user_password, user_email) VALUES (?, ?, ?)"
    );
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmtInsertUser->bind_param("sss", $username, $hashedPassword, $email);
    $stmtInsertUser->execute();
    $lastInsertId = (int) $sqlConn->insert_id;
    $stmtInsertUser->close();
    $stmtInsertUser = null;

    $stmtInsertDetails = $sqlConn->prepare(
        "INSERT INTO user_details (user_birthday, user_full_name, job, user_id) VALUES (?, ?, ?, ?)"
    );
    $stmtInsertDetails->bind_param("sssi", $birth, $fullName, $job, $lastInsertId);
    $stmtInsertDetails->execute();

    $sqlConn->commit();

    $_SESSION['alert_success'][] = [
        'type' => 'Registration Complete',
        'message' => 'Akun berhasil dibuat! Silakan login.'
    ];
    $redirectTo = '/login';
} catch (\Throwable $th) {
    if ($sqlConn instanceof mysqli) {
        try {
            $sqlConn->rollback();
        } catch (\Throwable $ignored) {
            // Tidak ada transaksi aktif.
        }
    }

    error_log("Regis Error: " . $th->getMessage());
    $_SESSION['alert'][] = [
        'type' => 'regis_failed',
        'message' => 'Gagal membuat akun. Coba lagi nanti.'
    ];
} finally {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($stmtInsertUser instanceof mysqli_stmt) {
        $stmtInsertUser->close();
    }
    if ($stmtInsertDetails instanceof mysqli_stmt) {
        $stmtInsertDetails->close();
    }
    if ($sqlConn instanceof mysqli) {
        $sqlConn->close();
    }
}

header("Location: " . $redirectTo);
exit();
