<?php
require_once __DIR__ . "/../Core/auth.php";
cofi_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Method Not Allowed");
}

// Form update/delete cafe wajib menyertakan token CSRF.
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

// 1. TANGKAP SEMUA INPUT
$cafeId = (int) ($_POST['id'] ?? 0);
$nama = trim((string) ($_POST['nama'] ?? ''));
$rating = (string) ($_POST['rating'] ?? '0');
$minPrice = (string) ($_POST['min_price'] ?? '0');
$maxPrice = (string) ($_POST['max_price'] ?? '0');
$avgPrice = (string) ($_POST['avg_price'] ?? '0');
$desc = (string) ($_POST['deskripsi'] ?? '');
$lat = (string) ($_POST['latitude'] ?? '');
$long = (string) ($_POST['longitude'] ?? '');
$categoriesString = (string) ($_POST['categories'] ?? '');
$categoriesProvided = array_key_exists('categories', $_POST);

if ($cafeId <= 0) {
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'ID cafe tidak valid.'];
    header("Location: /cafe/update");
    exit();
}

if ($nama === '' || $lat === '' || $long === '' || !is_numeric($lat) || !is_numeric($long)) {
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Nama cafe, latitude, dan longitude wajib diisi dengan benar.'];
    header("Location: /cafe/update");
    exit();
}

$allowedCategories = [
    'productivity',
    'social space',
    'roastery',
    'live music',
    'outdoor seating',
    'pet friendly',
];
$categories = [];

if ($categoriesProvided) {
    foreach (explode(',', $categoriesString) as $categoryName) {
        $categoryName = trim($categoryName);
        if (in_array($categoryName, $allowedCategories, true)) {
            $categories[] = $categoryName;
        }
    }
    $categories = array_values(array_unique($categories));
}

// Validasi file upload sebelum menyentuh database.
$uploadFile = $_FILES['foto'] ?? null;
$hasNewPhoto = is_array($uploadFile) && (int) ($uploadFile['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;
$newPhotoExt = '';
$newPhotoTmp = '';
$newPhotoDestination = '';

if ($hasNewPhoto) {
    $originalName = (string) ($uploadFile['name'] ?? '');
    $newPhotoTmp = (string) ($uploadFile['tmp_name'] ?? '');
    $newPhotoSize = (int) ($uploadFile['size'] ?? 0);
    $newPhotoExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $mimeType = is_file($newPhotoTmp) ? (new finfo(FILEINFO_MIME_TYPE))->file($newPhotoTmp) : false;

    if (
        !in_array($newPhotoExt, $allowedExtensions, true)
        || $newPhotoSize <= 0
        || $newPhotoSize >= 7000000
        || !is_uploaded_file($newPhotoTmp)
        || !in_array($mimeType, $allowedMimeTypes, true)
    ) {
        $_SESSION['alert'][] = ['type' => 'error', 'message' => 'File foto tidak valid. Gunakan JPG, PNG, atau WEBP maksimal 7 MB.'];
        header("Location: /cafe/update");
        exit();
    }
}

$stmt = null;
$insPhoto = null;
$delCat = null;
$insCat = null;
$newPhotoSaved = false;
$redirectTo = '/cafe/update';

try {
    $sqlConn->begin_transaction();

    // --- 2. SIMPAN FOTO BARU (APPEND MODE) ---
    if ($hasNewPhoto) {
        $uploadDir = __DIR__ . "/../../public/uploads/cafe_image/";
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new RuntimeException('Folder upload tidak bisa dibuat.');
        }

        $newName = 'cafe_' . uniqid('', true) . '.' . $newPhotoExt;
        $newPhotoDestination = $uploadDir . $newName;

        if (!move_uploaded_file($newPhotoTmp, $newPhotoDestination)) {
            throw new RuntimeException('Gagal menyimpan file foto.');
        }
        $newPhotoSaved = true;

        $photoToSave = '/uploads/cafe_image/' . $newName;
        $insPhoto = $sqlConn->prepare("INSERT INTO cafe_photos (cafe_id, file_path) VALUES (?, ?)");
        $insPhoto->bind_param("is", $cafeId, $photoToSave);
        $insPhoto->execute();
    }

    // --- 3. UPDATE DATA UTAMA CAFE ---
    $updateCafeSql = "UPDATE cafes SET cafe_name=?, rating=?, price_min=?, price_max=?, price_avg=?, cafe_description=?, latitude=?, longitude=? WHERE cafe_id=?";
    $stmt = $sqlConn->prepare($updateCafeSql);
    $stmt->bind_param(
        "sddddsssi",
        $nama,
        $rating,
        $minPrice,
        $maxPrice,
        $avgPrice,
        $desc,
        $lat,
        $long,
        $cafeId
    );
    $stmt->execute();

    // --- 4. UPDATE KATEGORI ---
    if ($categoriesProvided) {
        $delCat = $sqlConn->prepare("DELETE FROM cafe_categories WHERE cafe_id = ?");
        $delCat->bind_param("i", $cafeId);
        $delCat->execute();

        if (!empty($categories)) {
            $insCat = $sqlConn->prepare("INSERT INTO cafe_categories (cafe_id, category_name) VALUES (?, ?)");
            foreach ($categories as $categoryName) {
                $insCat->bind_param("is", $cafeId, $categoryName);
                $insCat->execute();
            }
        }
    }

    $sqlConn->commit();

    $_SESSION['alert_success'][] = ['type' => 'success_edit_cafe', 'message' => 'Cafe berhasil diedit!'];
} catch (\Throwable $th) {
    try {
        $sqlConn->rollback();
    } catch (\Throwable $ignored) {
        // Tidak ada transaksi aktif.
    }

    if ($newPhotoSaved && is_file($newPhotoDestination)) {
        unlink($newPhotoDestination);
    }

    error_log('handler_update_cafe error: ' . $th->getMessage());
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Gagal mengupdate cafe. Cek log sistem.'];
} finally {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($insPhoto instanceof mysqli_stmt) {
        $insPhoto->close();
    }
    if ($delCat instanceof mysqli_stmt) {
        $delCat->close();
    }
    if ($insCat instanceof mysqli_stmt) {
        $insCat->close();
    }
    if ($sqlConn instanceof mysqli) {
        $sqlConn->close();
    }
}

header("Location: " . $redirectTo);
exit();
