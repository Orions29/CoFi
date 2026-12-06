<?php
require_once __DIR__ . "/../Core/auth.php";
cofi_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Method Not Allowed");
}

cofi_require_csrf('/admin/usermanage');

require_once __DIR__ . "/../Core/database.php";

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'error',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
    header("Location: /admin/usermanage");
    exit();
}

$action = (string) ($_POST['action'] ?? '');
$userId = (int) ($_POST['user_id'] ?? 0);

if ($action !== 'delete_user' || $userId <= 0) {
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Permintaan tidak valid.'];
    header("Location: /admin/usermanage");
    exit();
}

// Jangan sampai admin menghapus akunnya sendiri.
if (isset($_SESSION['user_id']) && $userId === (int) $_SESSION['user_id']) {
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Kamu tidak bisa menghapus akunmu sendiri.'];
    header("Location: /admin/usermanage");
    exit();
}

$stmt = null;

try {
    $stmt = $sqlConn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['alert_success'][] = ['type' => 'success_delete_user', 'message' => 'User berhasil dihapus.'];
    } else {
        $_SESSION['alert'][] = ['type' => 'error', 'message' => 'User tidak ditemukan.'];
    }
} catch (\Throwable $th) {
    error_log('admin_handler_userManage error: ' . $th->getMessage());
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Gagal menghapus user. Cek log sistem.'];
} finally {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($sqlConn instanceof mysqli) {
        $sqlConn->close();
    }
}

header("Location: /admin/usermanage");
exit();
