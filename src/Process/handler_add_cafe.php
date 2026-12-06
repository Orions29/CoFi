<?php
require_once __DIR__ . "/../Core/auth.php";
cofi_require_admin();

require_once __DIR__ . "/../Core/database.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'error',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
    header("Location: /cafe/add");
    exit();
}

// Flag & Path Default
$redirectPath = '/cafe/add';
$uploadedFiles = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_cafe_attempt') {
    $postedToken = (string) ($_POST['add_cafe_token_attempt'] ?? '');
    $sessionToken = (string) ($_SESSION['add_cafe_token'] ?? '');

    // Token tidak boleh null; hash_equals hanya menerima string.
    if ($sessionToken === '' || $postedToken === '' || !hash_equals($sessionToken, $postedToken)) {
        $_SESSION['alert'][] = ['type' => 'Invalid_Token', 'message' => 'Token keamanan tidak valid. Silakan muat ulang halaman.'];
        header("Location: " . $redirectPath);
        exit();
    }

    $cafeName = trim((string) ($_POST['namaCafeAdd'] ?? ''));
    $cafeEmail = trim((string) ($_POST['cafeEmailAdd'] ?? ''));
    $latitude = (string) ($_POST['latitudeAdd'] ?? '');
    $longitude = (string) ($_POST['longitudeAdd'] ?? '');
    $description = (string) ($_POST['cafeDescriptionAdd'] ?? '');
    $minPrice = (string) ($_POST['minPriceAdd'] ?? '0');
    $maxPrice = (string) ($_POST['maxPriceAdd'] ?? '0');
    $avgPrice = (string) ($_POST['avgPriceAdd'] ?? '0');
    $rating = (string) ($_POST['ratingCafeAdd'] ?? '0');

    // Validasi input wajib.
    if ($cafeName === '' || $latitude === '' || $longitude === '' || !is_numeric($latitude) || !is_numeric($longitude)) {
        $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Nama cafe, latitude, dan longitude wajib diisi dengan benar.'];
        header("Location: " . $redirectPath);
        exit();
    }

    if ($cafeEmail !== '' && !filter_var($cafeEmail, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Format email cafe tidak valid.'];
        header("Location: " . $redirectPath);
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

    if (isset($_POST['category']) && is_array($_POST['category'])) {
        foreach ($_POST['category'] as $categoryName) {
            $categoryName = trim((string) $categoryName);
            if (in_array($categoryName, $allowedCategories, true)) {
                $categories[] = $categoryName;
            }
        }
        $categories = array_values(array_unique($categories));
    }

    $stmtCafe = null;
    $stmtCat = null;
    $stmtPhoto = null;

    try {
        $sqlConn->begin_transaction();

        $sqlCafe = "INSERT INTO cafes (cafe_name, cafe_email, latitude, longitude, cafe_description, price_min, price_max, price_avg, rating)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtCafe = $sqlConn->prepare($sqlCafe);
        $stmtCafe->bind_param(
            "ssddsdddd",
            $cafeName,
            $cafeEmail,
            $latitude,
            $longitude,
            $description,
            $minPrice,
            $maxPrice,
            $avgPrice,
            $rating
        );
        $stmtCafe->execute();
        $newCafeId = (int) $sqlConn->insert_id;

        if (!empty($categories)) {
            $stmtCat = $sqlConn->prepare("INSERT INTO cafe_categories (cafe_id, category_name) VALUES (?, ?)");
            foreach ($categories as $categoryName) {
                $stmtCat->bind_param("is", $newCafeId, $categoryName);
                $stmtCat->execute();
            }
        }

        $files = $_FILES['cafePicture'] ?? null;
        $hasUploadedFiles = is_array($files)
            && isset($files['name'], $files['tmp_name'], $files['size'], $files['error'])
            && is_array($files['name'])
            && is_array($files['tmp_name'])
            && is_array($files['size'])
            && is_array($files['error']);

        if ($hasUploadedFiles) {
            $stmtPhoto = $sqlConn->prepare("INSERT INTO cafe_photos (cafe_id, file_path) VALUES (?, ?)");
            $uploadDir = __DIR__ . "/../../public/uploads/cafe_image/";

            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new RuntimeException('Folder upload tidak bisa dibuat.');
            }

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $totalFiles = count($files['name']);

            for ($i = 0; $i < $totalFiles; $i++) {
                $fileError = (int) $files['error'][$i];

                if ($fileError !== UPLOAD_ERR_OK) {
                    continue;
                }

                $fileName = (string) $files['name'][$i];
                $fileTmp = (string) $files['tmp_name'][$i];
                $fileSize = (int) $files['size'][$i];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if (!in_array($fileExt, $allowedExtensions, true) || $fileSize <= 0 || $fileSize >= 7000000 || !is_uploaded_file($fileTmp)) {
                    continue;
                }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($fileTmp);
                if (!in_array($mimeType, $allowedMimeTypes, true)) {
                    continue;
                }

                $newFileName = uniqid('cafe_', true) . "." . $fileExt;
                $fileDestination = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmp, $fileDestination)) {
                    $uploadedFiles[] = $fileDestination;
                    $dbPath = '/uploads/cafe_image/' . $newFileName;
                    $stmtPhoto->bind_param("is", $newCafeId, $dbPath);
                    $stmtPhoto->execute();
                }
            }
        }

        $sqlConn->commit();
        $_SESSION['alert_success'][] = ['type' => 'success_add_cafe', 'message' => 'Cafe berhasil ditambahkan!'];
        $redirectPath = '/cafe/update';
    } catch (\Throwable $th) {
        try {
            $sqlConn->rollback();
        } catch (\Throwable $ignored) {
            // Tidak ada transaksi aktif.
        }

        foreach ($uploadedFiles as $uploadedFile) {
            if (is_file($uploadedFile)) {
                unlink($uploadedFile);
            }
        }

        error_log("Add Cafe Error: " . $th->getMessage());
        $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Gagal menambahkan cafe. Cek log sistem.'];
    } finally {
        if ($stmtCafe instanceof mysqli_stmt) {
            $stmtCafe->close();
        }
        if ($stmtCat instanceof mysqli_stmt) {
            $stmtCat->close();
        }
        if ($stmtPhoto instanceof mysqli_stmt) {
            $stmtPhoto->close();
        }
        if ($sqlConn instanceof mysqli) {
            $sqlConn->close();
        }
    }
} else {
    $_SESSION['alert'][] = ['type' => 'error', 'message' => 'Akses ilegal.'];
}

header("Location: " . $redirectPath);
exit();
