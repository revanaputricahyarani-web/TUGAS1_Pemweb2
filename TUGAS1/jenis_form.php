<?php
// jenis_form.php — Form tambah/edit Level
require_once 'auth.php';
require_once 'koneksi.php';

$id    = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$edit  = false;
$nama  = '';

if ($id > 0) {
    $edit  = true;
    $res   = mysqli_query($koneksi, "SELECT * FROM jenis WHERE id=$id LIMIT 1");
    $row   = mysqli_fetch_assoc($res);
    $nama  = $row['nama'] ?? '';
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

                <div class="section-title mb-4">
                    <h4>
                        <i class="fa fa-<?= $edit ? 'pen' : 'plus' ?> me-2" style="color:var(--accent)"></i>
                        <?= $edit ? 'Edit Level' : 'Tambah Level' ?>
                    </h4>
                    <p><?= $edit ? "Edit data level ID: $id" : "Tambahkan jenjang pendidikan baru" ?></p>
                </div>

                <form method="POST" action="jenis_simpan.php">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="mode" value="<?= $edit ? 'edit' : 'tambah' ?>">

                    <div class="mb-4">
                        <label class="form-label" for="nama">
                            <i class="fa fa-tag me-1" style="color:var(--accent)"></i>Nama Level
                        </label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               placeholder="Contoh: SD, SMP, SMA, S1 ..."
                               value="<?= htmlspecialchars($nama) ?>" required>
                        <div class="form-text">Isi dengan nama jenjang pendidikan, contoh: TK, SD, SMP, SMA, D3, S1, S2.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="fa fa-save me-1"></i> <?= $edit ? 'Simpan Perubahan' : 'Tambah Data' ?>
                        </button>
                        <a href="jenis_list.php" class="btn btn-dark-custom">
                            <i class="fa fa-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
