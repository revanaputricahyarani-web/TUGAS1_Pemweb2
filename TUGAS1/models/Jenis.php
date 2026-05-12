<?php
// models/Jenis.php — Model untuk tabel jenis (level pendidikan)
class JenisModel {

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
        return $result ? mysqli_fetch_assoc($result) : null;
    }

    public function insert($nama) {
        $nama = mysqli_real_escape_string($this->koneksi, trim($nama));
        if (empty($nama)) return false;
        return mysqli_query($this->koneksi, "INSERT INTO jenis (nama) VALUES ('$nama')");
    }

    public function update($id, $nama) {
        $id   = (int)$id;
        $nama = mysqli_real_escape_string($this->koneksi, trim($nama));
        if (!$id || empty($nama)) return false;
        return mysqli_query($this->koneksi, "UPDATE jenis SET nama='$nama' WHERE id=$id");
    }

    public function delete($id) {
        $id = (int)$id;
        if (!$id) return false;
        return mysqli_query($this->koneksi, "DELETE FROM jenis WHERE id=$id");
    }
}
?>
