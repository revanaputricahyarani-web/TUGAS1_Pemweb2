<?php
// jenis_hapus.php — Hapus data level
require_once 'auth.php';
require_once 'koneksi.php';
require_once 'controller/Jenis.php';

$id   = (int)($_GET['id'] ?? 0);
$ctrl = new JenisController($koneksi);

if ($id > 0) {
    $ok = $ctrl->hapus($id);
    $_SESSION['msg'] = $ok ? "Level berhasil dihapus." : "Gagal menghapus level.";
} else {
    $_SESSION['msg'] = "ID tidak valid.";
}

header("Location: jenis_list.php");
exit;
?>
