<?php
require_once __DIR__ . "/../../Core/database.php";

$totalCafe = 0;
$totalUser = 0;
$recentCafes = null;

if ($sqlConn) {
    try {
        $resCafe = $sqlConn->query("SELECT COUNT(*) as total FROM cafes");
        $totalCafe = (int) ($resCafe->fetch_assoc()['total'] ?? 0);

        $resUser = $sqlConn->query("SELECT COUNT(*) as total FROM users");
        $totalUser = (int) ($resUser->fetch_assoc()['total'] ?? 0);

        $sqlRecent = "SELECT 
                        c.cafe_id, 
                        c.cafe_name, 
                        c.cafe_description,
                        c.created_at,
                        (SELECT file_path FROM cafe_photos cp WHERE cp.cafe_id = c.cafe_id LIMIT 1) as thumbnail
                      FROM cafes c 
                      ORDER BY c.cafe_id DESC 
                      LIMIT 5";
        $recentCafes = $sqlConn->query($sqlRecent);
    } catch (\Throwable $th) {
        error_log('admin_dashboard error: ' . $th->getMessage());
        $_SESSION['alert'][] = [
            'type' => 'error',
            'message' => 'Gagal mengambil data dashboard.'
        ];
    } finally {
        if ($sqlConn instanceof mysqli) {
            $sqlConn->close();
        }
    }
}
?>

<div class="main-container admin-dashboard">
    <div class="form-container dashboard-page-container" id="edit-cafe-wrapper">

        <div class="title-container d-flex align-items-center flex-column" style="width: 100%;">
            <h1>Admin Dashboard</h1>
            <hr class="divider-soft">
        </div>
        <!-- Container Utama untuk dashboard -->
        <div class="dashboard-container">
            <!-- Wrapper untuk counter user dan cafe -->
            <div class="counter-wrapper">
                <div class="counter-contents" id="cafe-counter">
                    <div class="counter-title-wrapper d-flex align-items-center" style="width: 100%;">
                        <span class="material-symbols-outlined">storefront</span>
                        <h2> Cafe Counter</h2>
                    </div>
                    <h1><?= number_format($totalCafe) ?></h1>
                </div>
                <div class="counter-contents" id="user-counter">
                    <div class="counter-title-wrapper d-flex align-items-center">
                        <span class="material-symbols-outlined">supervised_user_circle</span>
                        <h2> User Counter</h2>
                    </div>
                    <h1><?= number_format($totalUser) ?></h1>
                </div>
            </div>
            <!-- Wrapper buat Cafe Recent Activity -->
            <div class="cafe-recent-wrapper">
                <div class="title-recent-cafe-wrapper d-flex justify-content-start align-items-center mb-1 ms-2">
                    <span class="material-symbols-outlined" style="margin-right: 6px; font-size:2rem;">history</span>
                    <h2>Recent Cafe Activity</h2>
                </div>
                <!-- Wrapper Isi Semua Cafe -->
                <div class="cafe-table-wrapper">
                    <!-- kalau Ada Isinya Tampilkan -->
                    <?php if ($recentCafes && $recentCafes->num_rows > 0): ?>
                        <?php while ($cafe = $recentCafes->fetch_assoc()):
                            $imgSrc = !empty($cafe['thumbnail']) ? $cafe['thumbnail'] : '/assets/img/default-cafe.png';
                            $shortDesc = substr((string) $cafe['cafe_description'], 0, 100) . '...';
                        ?>
                            <div class="card mb-3" style="max-width: 100%; max-height:150px;">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="<?= htmlspecialchars($imgSrc) ?>" class="img-fluid rounded-start" alt="Cafe Image" style="height: 150px; object-fit: cover; ">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= htmlspecialchars($cafe['cafe_name']) ?></h5>
                                            <p class="card-text"><?= htmlspecialchars($shortDesc) ?></p>
                                            <p class="card-text"><small class="text-body-secondary">ID : <?= $cafe['cafe_id'] ?> , Last Modified : <?= $cafe['created_at'] ?></small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="alert alert-warning m-3">Belum ada data cafe nih, bang Admin</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="next-feat d-flex align-items-center">
                <h1>Coming Soon Admin Tool</h1>
            </div>
        </div>
    </div>
</div>