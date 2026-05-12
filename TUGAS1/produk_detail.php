<?php
// produk_detail.php — Detail Study
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Produk.php';

$id   = (int)($_GET['id'] ?? 0);
$ctrl = new ProdukController($koneksi);
$row  = $ctrl->getById($id);

if (!$row) {
    $_SESSION['msg'] = "Data tidak ditemukan.";
    header("Location: produk_list.php");
    exit;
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
                        <h4><i class="fa fa-eye me-2" style="color:var(--accent)"></i>Detail Study</h4>
                        <p>Informasi lengkap riwayat pendidikan</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="produk_form.php?id=<?= $row['id'] ?>" class="btn btn-dark-custom btn-sm">
                            <i class="fa fa-pen me-1"></i> Edit
                        </a>
                        <a href="produk_list.php" class="btn btn-accent btn-sm">
                            <i class="fa fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Foto -->
                    <div class="col-md-4 text-center">
                        <?php if (!empty($row['foto_sekolah']) && file_exists('img/' . $row['foto_sekolah'])): ?>
                            <img src="img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                 alt="foto sekolah"
                                 style="width:100%;max-width:280px;height:200px;object-fit:cover;border-radius:16px;box-shadow:0 8px 30px rgba(26,26,46,.15);">
                        <?php else: ?>
                            <div style="width:100%;max-width:280px;height:200px;border-radius:16px;background:linear-gradient(135deg,var(--primary),var(--accent2));display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                <i class="fa fa-school" style="font-size:3rem;color:rgba(255,255,255,.5)"></i>
                            </div>
                        <?php endif; ?>
                        <div class="mt-3">
                            <span class="badge-level"><?= htmlspecialchars($row['nama_level'] ?? '-') ?></span>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="col-md-8">
                        <h3 style="font-size:1.6rem;color:var(--primary);margin-bottom:.5rem;">
                            <?= htmlspecialchars($row['nama']) ?>
                        </h3>

                        <div class="mb-3">
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <div style="background:var(--light);border-radius:10px;padding:.8rem 1rem;">
                                        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted);font-weight:600;">Level</div>
                                        <div style="font-weight:700;color:var(--primary);margin-top:.2rem;">
                                            <?= htmlspecialchars($row['nama_level'] ?? '-') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div style="background:var(--light);border-radius:10px;padding:.8rem 1rem;">
                                        <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted);font-weight:600;">Tahun Lulus</div>
                                        <div style="font-weight:700;color:var(--accent);margin-top:.2rem;">
                                            <?= htmlspecialchars($row['tahun_lulus'] ?? '-') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="background:var(--light);border-radius:12px;padding:1.2rem;">
                            <div style="font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted);font-weight:600;margin-bottom:.5rem;">Keterangan</div>
                            <p style="color:var(--primary);font-size:.92rem;line-height:1.7;margin:0;">
                                <?= nl2br(htmlspecialchars($row['keterangan'] ?? 'Tidak ada keterangan.')) ?>
                            </p>
                        </div>

                        <div class="mt-3 d-flex gap-2">
                            <a href="produk_form.php?id=<?= $row['id'] ?>" class="btn btn-accent btn-sm">
                                <i class="fa fa-pen me-1"></i> Edit Data
                            </a>
                            <a href="produk_hapus.php?id=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm btn-delete-confirm">
                                <i class="fa fa-trash me-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
