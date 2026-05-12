<?php
// produk_simpan.php — Handler POST simpan/edit produk (study)
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Produk.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: produk_list.php");
    exit;
}

$ctrl  = new ProdukController($koneksi);
$mode  = $_POST['mode'] ?? 'tambah';
$id    = (int)($_POST['id'] ?? 0);

$data = [
    'nama'        => trim($_POST['nama'] ?? ''),
    'idlevel'     => (int)($_POST['idlevel'] ?? 0),
    'keterangan'  => trim($_POST['keterangan'] ?? ''),
    'tahun_lulus' => trim($_POST['tahun_lulus'] ?? ''),
    'foto_lama'   => trim($_POST['foto_lama'] ?? ''),
];

$file = $_FILES['foto_sekolah'] ?? null;

if ($mode === 'edit' && $id > 0) {
    $ok = $ctrl->edit($id, $data, $file);
    $_SESSION['msg'] = $ok ? "Study berhasil diperbarui." : "Gagal memperbarui study.";
} else {
    $ok = $ctrl->tambah($data, $file);
    $_SESSION['msg'] = $ok ? "Study berhasil ditambahkan." : "Gagal menambahkan study.";
}

header("Location: produk_list.php");
exit;
?>
