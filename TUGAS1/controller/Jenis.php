<?php
// controller/Jenis.php — Controller CRUD untuk tabel jenis (level)
// Bisa juga dipanggil via jenis_simpan.php

class JenisController {

    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function getAll() {
        $result = mysqli_query($this->koneksi, "SELECT * FROM jenis ORDER BY id ASC");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    public function getById($id) {
        $id = (int)$id;
        $result = mysqli_query($this->koneksi, "SELECT * FROM jenis WHERE id=$id LIMIT 1");
        return mysqli_fetch_assoc($result);
    }

    public function tambah($nama) {
        $nama = mysqli_real_escape_string($this->koneksi, $nama);
        if (empty($nama)) return false;
        return mysqli_query($this->koneksi, "INSERT INTO jenis (nama) VALUES ('$nama')");
    }

    public function edit($id, $nama) {
        $id   = (int)$id;
        $nama = mysqli_real_escape_string($this->koneksi, $nama);
        if (empty($nama) || $id <= 0) return false;
        return mysqli_query($this->koneksi, "UPDATE jenis SET nama='$nama' WHERE id=$id");
    }

    public function hapus($id) {
        $id = (int)$id;
        if ($id <= 0) return false;
        return mysqli_query($this->koneksi, "DELETE FROM jenis WHERE id=$id");
    }
}
?>
