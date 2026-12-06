<?php
require_once __DIR__ . "/../Core/auth.php";
cofi_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Method Not Allowed");
}

cofi_require_csrf('/cafe/update');

require_once __DIR__ . "/../Core/database.php";

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'error',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
    header("Location: /cafe/update");
    exit();
}

$cafeId = (int) ($_POST['id'] ?? 0);

if ($cafeId <= 0) {
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'ID cafe tidak valid.'];
    header("Location: /cafe/update");
    exit();
}

$stmt = null;
$deleteStmt = null;
$photoPaths = [];

try {
    $stmt = $sqlConn->prepare("SELECT file_path FROM cafe_photos WHERE cafe_id = ?");
    $stmt->bind_param("i", $cafeId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $photoPaths[] = (string) $row['file_path'];
    }

    // Foreign key ON DELETE CASCADE akan menghapus foto & kategori terkait.
    $deleteStmt = $sqlConn->prepare("DELETE FROM cafes WHERE cafe_id = ?");
    $deleteStmt->bind_param("i", $cafeId);
    $deleteStmt->execute();

    if ($deleteStmt->affected_rows === 0) {
        $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Cafe tidak ditemukan.'];
    } else {
        // Hapus file hanya kalau path-nya benar-benar berada di folder uploads.
        $publicDir = realpath(__DIR__ . "/../../public");
        $uploadsDir = realpath(__DIR__ . "/../../public/uploads");

        if ($publicDir && $uploadsDir) {
            foreach ($photoPaths as $photoPath) {
                $file = realpath($publicDir . $photoPath);

                if (
                    $file !== false
                    && is_file($file)
                    && str_starts_with($file, $uploadsDir . DIRECTORY_SEPARATOR)
                ) {
                    unlink($file);
                }
            }
        }

        $_SESSION['alert_success'][] = ['type' => 'success_delete_cafe', 'message' => 'Cafe berhasil dihapus.'];
    }
} catch (\Throwable $th) {
    error_log('handler_delete_cafe error: ' . $th->getMessage());
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Gagal menghapus cafe. Cek log sistem.'];
} finally {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($deleteStmt instanceof mysqli_stmt) {
        $deleteStmt->close();
    }
    if ($sqlConn instanceof mysqli) {
        $sqlConn->close();
    }
}

header("Location: /cafe/update");
exit();
