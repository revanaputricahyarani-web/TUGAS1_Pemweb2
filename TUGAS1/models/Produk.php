<?php
// models/Produk.php — Model untuk tabel produk (studies)
class ProdukModel {

    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function getAll() {
        $sql = "SELECT p.*, j.nama AS nama_level
                FROM produk p
                LEFT JOIN jenis j ON p.idlevel = j.id
                ORDER BY p.tahun_lulus ASC";
        $result = mysqli_query($this->koneksi, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    public function getById($id) {
        $id = (int)$id;
        $sql = "SELECT p.*, j.nama AS nama_level
                FROM produk p
                LEFT JOIN jenis j ON p.idlevel = j.id
                WHERE p.id=$id LIMIT 1";
        $result = mysqli_query($this->koneksi, $sql);
        return $result ? mysqli_fetch_assoc($result) : null;
    }

    public function insert($nama, $idlevel, $keterangan, $tahun_lulus, $foto = '') {
        $nama        = mysqli_real_escape_string($this->koneksi, $nama);
        $idlevel     = (int)$idlevel;
        $keterangan  = mysqli_real_escape_string($this->koneksi, $keterangan);
        $tahun_lulus = mysqli_real_escape_string($this->koneksi, $tahun_lulus);
        $foto        = mysqli_real_escape_string($this->koneksi, $foto);

        $sql = "INSERT INTO produk (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
                VALUES ('$nama', $idlevel, '$keterangan', '$tahun_lulus', '$foto')";
        return mysqli_query($this->koneksi, $sql);
    }

    public function update($id, $nama, $idlevel, $keterangan, $tahun_lulus, $foto = null) {
        $id          = (int)$id;
        $nama        = mysqli_real_escape_string($this->koneksi, $nama);
        $idlevel     = (int)$idlevel;
        $keterangan  = mysqli_real_escape_string($this->koneksi, $keterangan);
        $tahun_lulus = mysqli_real_escape_string($this->koneksi, $tahun_lulus);

        $foto_sql = '';
        if ($foto !== null) {
            $foto = mysqli_real_escape_string($this->koneksi, $foto);
            $foto_sql = ", foto_sekolah='$foto'";
        }

        $sql = "UPDATE produk
                SET nama='$nama', idlevel=$idlevel, keterangan='$keterangan',
                    tahun_lulus='$tahun_lulus'$foto_sql
                WHERE id=$id";
        return mysqli_query($this->koneksi, $sql);
    }

    public function delete($id) {
        $id = (int)$id;
        if (!$id) return false;
        return mysqli_query($this->koneksi, "DELETE FROM produk WHERE id=$id");
    }
}
?>
