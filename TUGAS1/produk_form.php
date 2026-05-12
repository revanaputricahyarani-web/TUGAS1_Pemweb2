<?php
// produk_form.php — Form tambah/edit Study
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Produk.php';

$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$ctrl = new ProdukController($koneksi);
$edit = false;
$row  = [
    'nama'        => '',
    'idlevel'     => '',
    'keterangan'  => '',
    'tahun_lulus' => '',
    'foto_sekolah'=> '',
];

if ($id > 0) {
    $edit = true;
    $res  = $ctrl->getById($id);
    if ($res) $row = $res;
}

// Ambil semua level untuk dropdown
$levels = mysqli_query($koneksi, "SELECT * FROM jenis ORDER BY id ASC");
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
                        <?= $edit ? 'Edit Study' : 'Tambah Study' ?>
                    </h4>
                    <p><?= $edit ? "Edit riwayat pendidikan ID: $id" : "Tambah riwayat pendidikan baru" ?></p>
                </div>

                <form method="POST" action="produk_simpan.php" enctype="multipart/form-data">
                    <input type="hidden" name="id"       value="<?= $id ?>">
                    <input type="hidden" name="mode"     value="<?= $edit ? 'edit' : 'tambah' ?>">
                    <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($row['foto_sekolah']) ?>">

                    <div class="row g-3">

                        <!-- Nama Sekolah -->
                        <div class="col-12">
                            <label class="form-label" for="nama">
                                <i class="fa fa-school me-1" style="color:var(--accent)"></i>Nama Sekolah / Institusi
                            </label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                   placeholder="Contoh: SDN 01 Bekasi, Universitas Gunadarma ..."
                                   value="<?= htmlspecialchars($row['nama']) ?>" required>
                        </div>

                        <!-- Level -->
                        <div class="col-md-6">
                            <label class="form-label" for="idlevel">
                                <i class="fa fa-layer-group me-1" style="color:var(--accent)"></i>Level Pendidikan
                            </label>
                            <select class="form-select" id="idlevel" name="idlevel" required>
                                <option value="">— Pilih Level —</option>
                                <?php
                                mysqli_data_seek($levels, 0);
                                while ($lv = mysqli_fetch_assoc($levels)):
                                ?>
                                    <option value="<?= $lv['id'] ?>"
                                        <?= ($row['idlevel'] == $lv['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($lv['nama']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Tahun Lulus -->
                        <div class="col-md-6">
                            <label class="form-label" for="tahun_lulus">
                                <i class="fa fa-calendar me-1" style="color:var(--accent)"></i>Tahun Lulus
                            </label>
                            <input type="number" class="form-control" id="tahun_lulus" name="tahun_lulus"
                                   placeholder="Contoh: 2020"
                                   min="1990" max="<?= date('Y') + 5 ?>"
                                   value="<?= htmlspecialchars($row['tahun_lulus']) ?>">
                        </div>

                        <!-- Keterangan -->
                        <div class="col-12">
                            <label class="form-label" for="keterangan">
                                <i class="fa fa-align-left me-1" style="color:var(--accent)"></i>Keterangan
                            </label>
                            <textarea class="form-control" id="keterangan" name="keterangan"
                                      rows="3" placeholder="Deskripsi singkat tentang sekolah/institusi ini ..."><?= htmlspecialchars($row['keterangan']) ?></textarea>
                        </div>

                        <!-- Foto Sekolah -->
                        <div class="col-12">
                            <label class="form-label" for="foto_sekolah">
                                <i class="fa fa-image me-1" style="color:var(--accent)"></i>Foto Sekolah
                                <?= $edit ? '<small class="text-muted">(Biarkan kosong jika tidak ingin mengganti foto)</small>' : '' ?>
                            </label>

                            <?php if ($edit && !empty($row['foto_sekolah']) && file_exists('img/' . $row['foto_sekolah'])): ?>
                                <div class="mb-2">
                                    <img src="img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                         id="foto-preview"
                                         style="width:120px;height:90px;object-fit:cover;border-radius:10px;border:2px solid var(--border);"
                                         alt="foto saat ini">
                                    <div class="form-text">Foto saat ini</div>
                                </div>
                            <?php else: ?>
                                <div class="mb-2">
                                    <img id="foto-preview"
                                         style="display:none;width:120px;height:90px;object-fit:cover;border-radius:10px;border:2px solid var(--border);"
                                         alt="preview">
                                </div>
                            <?php endif; ?>

                            <input type="file" class="form-control" id="foto_sekolah" name="foto_sekolah"
                                   accept="image/jpeg,image/png,image/gif,image/webp">
                            <div class="form-text">Format: JPG, PNG, GIF, WEBP. Maksimal 2MB.</div>
                        </div>

                    </div><!-- /.row -->

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-accent">
                            <i class="fa fa-save me-1"></i> <?= $edit ? 'Simpan Perubahan' : 'Tambah Data' ?>
                        </button>
                        <a href="produk_list.php" class="btn btn-dark-custom">
                            <i class="fa fa-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
