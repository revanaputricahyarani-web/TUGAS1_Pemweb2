<?php
// produk_list.php — Daftar Studies dengan foto sekolah
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Produk.php';

$ctrl = new ProdukController($koneksi);
$data = $ctrl->getAll();

$msg = '';
if (isset($_SESSION['msg'])) {
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}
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
                        <h4><i class="fa fa-book me-2" style="color:var(--accent)"></i>Data Studies</h4>
                        <p>Riwayat pendidikan dari TK hingga Universitas</p>
                    </div>
                    <a href="produk_tambah.php" class="btn btn-accent">
                        <i class="fa fa-plus me-1"></i> Tambah Study
                    </a>
                </div>

                <?php if ($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show" style="border-radius:10px;font-size:.85rem;">
                        <i class="fa fa-circle-check me-2"></i><?= htmlspecialchars($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th style="width:45px">#</th>
                                <th style="width:80px">Foto</th>
                                <th>Nama Sekolah</th>
                                <th>Level</th>
                                <th>Tahun Lulus</th>
                                <th style="width:180px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (count($data) > 0):
                                foreach ($data as $row):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php if (!empty($row['foto_sekolah']) && file_exists('img/' . $row['foto_sekolah'])): ?>
                                        <img src="img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                             class="foto-sekolah-thumb" alt="foto">
                                    <?php else: ?>
                                        <div style="width:60px;height:60px;border-radius:8px;background:linear-gradient(135deg,var(--primary),var(--accent2));display:flex;align-items:center;justify-content:center;color:#fff;font-size:.7rem;text-align:center;">
                                            <i class="fa fa-school"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-weight:600;font-size:.9rem;"><?= htmlspecialchars($row['nama']) ?></div>
                                    <div style="font-size:.78rem;color:var(--muted);"><?= mb_strimwidth(htmlspecialchars($row['keterangan'] ?? ''), 0, 60, '...') ?></div>
                                </td>
                                <td><span class="badge-level"><?= htmlspecialchars($row['nama_level'] ?? '-') ?></span></td>
                                <td style="font-weight:500;"><?= htmlspecialchars($row['tahun_lulus'] ?? '-') ?></td>
                                <td>
                                    <a href="produk_detail.php?id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-outline-secondary me-1"
                                       data-bs-toggle="tooltip" title="Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="produk_form.php?id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-dark-custom me-1"
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <a href="produk_hapus.php?id=<?= $row['id'] ?>"
                                       class="btn btn-sm btn-danger btn-delete-confirm"
                                       data-bs-toggle="tooltip" title="Hapus">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5" style="color:var(--muted)">
                                    <i class="fa fa-book-open fa-2x mb-2 d-block"></i>
                                    Belum ada data study. <a href="produk_tambah.php">Tambah sekarang</a>.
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
