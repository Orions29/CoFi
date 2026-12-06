<?php
require_once __DIR__ . "/../../Core/database.php";

// Logic Searching
$searchKey = trim((string) ($_GET['searchKey'] ?? ''));
$userRows = [];

if (!$sqlConn) {
    $_SESSION['alert'][] = [
        'type' => 'error',
        'message' => 'Database sedang tidak tersedia. Coba lagi nanti.'
    ];
} else {
    $query = "SELECT * FROM users u";
    if ($searchKey !== '') {
        $query .= " WHERE username LIKE ?";
    }

    try {
        $stmt = $sqlConn->prepare($query);
        if ($searchKey !== '') {
            $searchTerm = "%{$searchKey}%";
            $stmt->bind_param("s", $searchTerm);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $userRows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
    } catch (\Throwable $th) {
        error_log('admin_usermanage error: ' . $th->getMessage());
        $_SESSION['alert'][] = [
            'type' => 'error',
            'message' => 'Gagal mengambil data user.'
        ];
    } finally {
        if ($sqlConn instanceof mysqli) {
            $sqlConn->close();
        }
    }
}
?>
<div class="title-container text-center mb-2">
    <h1 class="brand-title" style="color: var(--ca-primary);">User Manage</h1>
    <hr class="divider-soft">
</div>
<div class="main-container user-manage d-flex flex-column">
    <div class="form-container" id="user-manage-wrapper">
        <div class="main-form-wrapper user-manage-table-wrapper">
            <div class="form-wrapper d-flex justify-content-center">
                <form action="/admin/usermanage" method="get">
                    <div class="mb-3 form-floating d-flex justify-content-center align-items-center">
                        <input type="search" class="form-control" id="searchKey" placeholder="Cari User" name="searchKey" value="<?= htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8') ?>">
                        <label for="searchKey">Cari User</label>
                        <button class="btn " type="submit">Cari</button>
                    </div>
                </form>
            </div>
            <!-- header Tabel User -->
            <div class="user-manage-table header">
                <table>
                    <colgroup>
                        <col style="width: 10%">
                        <col style="width: 30%">
                        <col style="width: 30%">
                        <col style="width: 30%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>
                                Id
                            </th>
                            <th>
                                Username
                            </th>
                            <th>
                                Email
                            </th>
                            <th id="user-table-action" style="text-align: center;">
                                Action
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
            <!-- Tabel User -->
            <div class="user-manage-table contents">
                <table>
                    <colgroup>
                        <col style="width: 10%">
                        <col style="width: 30%">
                        <col style="width: 30%">
                        <col style="width: 30%">
                    </colgroup>
                    <?php
                    foreach ($userRows as $row):
                    ?>
                        <tr style="background-color:<?= ($row['admin_stat']) ? '#b7e5cd85' : '#f7f1de' ?> ;">
                            <td>
                                <?php
                                echo (int) $row['user_id'];
                                ?>
                            </td>
                            <td>
                                <?php
                                echo htmlspecialchars((string) $row['username'], ENT_QUOTES, 'UTF-8');
                                echo $row['username'] === ($_SESSION['username'] ?? '') ? " <span style='font-size: 15px; margin-left:4px;'> (it's You) </span>" : "";
                                ?>
                            </td>
                            <td>
                                <?php
                                echo htmlspecialchars((string) $row['user_email'], ENT_QUOTES, 'UTF-8');
                                ?>
                            </td>
                            <td>
                                <div class="action-container d-flex justify-content-center" style="gap: 5px;">
                                    <form action="" method="post" class="">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(cofi_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $row['user_id'] ?>">
                                        <button
                                            type="submit"
                                            name="action"
                                            value="delete_user"
                                            class="btn btn-danger"
                                            onclick="return confirm('Yakin mau hapus?')">
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                    <!-- FIXME - Ini mohon untuk bisa dibuat @Orions29 -->
                                    <!-- <form action="/" method="post">
                                        <button
                                            type="submit"
                                            name="action"
                                            value="update"
                                            class="btn update-btn">
                                            <i class="bi bi-pencil-square"></i>
                                            Update
                                        </button>
                                    </form> -->
                                </div>
                            </td>
                        </tr>
                    <?php
                    endforeach;
                    ?>
                </table>
            </div>
        </div>
    </div>
</div>