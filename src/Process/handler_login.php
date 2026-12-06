<?php
require_once __DIR__ . "/../Core/database.php";

// Pastikan request memang proses login.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'login_attempt') {
    header("Location: /login");
    exit();
}

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'login_failed',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
    header("Location: /login");
    exit();
}

$username = trim((string) ($_POST['usernameLogin'] ?? ''));
$password = (string) ($_POST['passwordLogin'] ?? '');

// Jangan pernah memanggil hash_equals dengan nilai null.
$postedToken = (string) ($_POST['login_token_attempt'] ?? '');
$sessionToken = (string) ($_SESSION['login_token'] ?? '');

if ($sessionToken === '' || $postedToken === '' || !hash_equals($sessionToken, $postedToken)) {
    $_SESSION['alert'][] = [
        'type' => 'login_failed',
        'message' => 'Sesi login kedaluwarsa. Silakan coba lagi.'
    ];
    header("Location: /login");
    exit();
}

if ($username === '' || $password === '') {
    $_SESSION['alert'][] = [
        'type' => 'login_failed',
        'message' => 'Username dan password wajib diisi.'
    ];
    header("Location: /login");
    exit();
}

$redirectTo = '/login';
$stmt = null;

try {
    // Nama tabel harus lowercase: Linux/MariaDB membedakan huruf besar-kecil.
    $stmt = $sqlConn->prepare("SELECT * FROM users WHERE BINARY username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        $_SESSION['alert'][] = [
            'type' => 'login_failed',
            'message' => 'Username tidak ditemukan.'
        ];
    } elseif (!password_verify($password, $user['user_password'])) {
        $_SESSION['alert'][] = [
            'type' => 'login_failed',
            'message' => 'Password salah.'
        ];
    } else {
        // Cegah session fixation.
        session_regenerate_id(true);

        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = ((int) $user['admin_stat'] === 1) ? 'admin' : 'user';

        unset($_SESSION['login_token']);
        $redirectTo = '/';
    }
} catch (\Throwable $th) {
    error_log("loginAttemptFailed - " . $th->getMessage() . ' ' . date('d-m-Y H:i:s'));
    $_SESSION['alert'][] = [
        'type' => 'login_failed',
        'message' => 'Terjadi kesalahan sistem. Coba lagi nanti.'
    ];
} finally {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($sqlConn instanceof mysqli) {
        $sqlConn->close();
    }
}

header("Location: " . $redirectTo);
exit();
