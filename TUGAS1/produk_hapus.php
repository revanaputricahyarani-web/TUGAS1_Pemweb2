<?php
// produk_hapus.php — Hapus data study
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Produk.php';

$id   = (int)($_GET['id'] ?? 0);
$ctrl = new ProdukController($koneksi);

if ($id > 0) {
    $ok = $ctrl->hapus($id);
    $_SESSION['msg'] = $ok ? "Study berhasil dihapus." : "Gagal menghapus study.";
} else {
    $_SESSION['msg'] = "ID tidak valid.";
}

header("Location: produk_list.php");
exit;
?>
