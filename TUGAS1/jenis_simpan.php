<?php
// jenis_simpan.php — Handler POST untuk simpan/edit jenis (level)
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Jenis.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: jenis_list.php");
    exit;
}

$ctrl  = new JenisController($koneksi);
$mode  = $_POST['mode'] ?? 'tambah';
$id    = (int)($_POST['id'] ?? 0);
$nama  = trim($_POST['nama'] ?? '');

if ($mode === 'edit' && $id > 0) {
    $ok = $ctrl->edit($id, $nama);
    $_SESSION['msg'] = $ok ? "Level berhasil diperbarui." : "Gagal memperbarui level.";
} else {
    $ok = $ctrl->tambah($nama);
    $_SESSION['msg'] = $ok ? "Level berhasil ditambahkan." : "Gagal menambahkan level.";
}

header("Location: jenis_list.php");
exit;
?>
