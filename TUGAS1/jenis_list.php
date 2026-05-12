<?php
// jenis_list.php — CRUD Level (TK, SD, SMP, dst)
require_once 'auth.php';
require_once 'koneksi.php';

// Flash message
$msg = '';
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}

$data = mysqli_query($koneksi, "SELECT * FROM jenis ORDER BY id ASC");
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container main-area">
    <div class="row g-4">

        <div class="col-lg-3 col-md-4">
            <?php include 'sidebar.php'; ?>
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="content-panel">

                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="section-title mb-0">
                        <h4><i class="fa fa-layer-group me-2" style="color:var(--accent)"></i>Data Level</h4>
                        <p>Manajemen level pendidikan (TK, SD, SMP, dst)</p>
                    </div>
                    <a href="jenis_form.php" class="btn btn-accent">
                        <i class="fa fa-plus me-1"></i> Tambah Level
                    </a>
                </div>

                <?php if ($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show" style="border-radius:10px;font-size:.85rem;">
                        <i class="fa fa-circle-check me-2"></i><?= htmlspecialchars($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th style="width:60px">#</th>
                                <th>ID</th>
                                <th>Nama Level</th>
                                <th style="width:160px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($data) > 0):
                                while ($row = mysqli_fetch_assoc($data)):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge-level"><?= $row['id'] ?></span></td>
                                <td style="font-weight:500;"><?= htmlspecialchars($row['nama']) ?></td>
                                <td>
                                    <a href="jenis_form.php?id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-dark-custom me-1"
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <a href="jenis_hapus.php?id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-danger btn-delete-confirm"
                                       data-bs-toggle="tooltip" title="Hapus">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4" style="color:var(--muted)">
                                    <i class="fa fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada data level. <a href="jenis_form.php">Tambah sekarang</a>.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
