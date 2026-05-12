<?php
// controller/Produk.php — Controller CRUD untuk tabel produk (studies)

class ProdukController {

    private $koneksi;
    private $uploadDir;

    public function __construct($koneksi, $uploadDir = 'img/') {
        $this->koneksi   = $koneksi;
        $this->uploadDir = rtrim($uploadDir, '/') . '/';
    }

    public function getAll() {
        $sql = "SELECT p.*, j.nama AS nama_level
                FROM produk p
                LEFT JOIN jenis j ON p.idlevel = j.id
                ORDER BY p.id ASC";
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
        return mysqli_fetch_assoc($result);
    }

    public function tambah($data, $file = null) {
        $nama        = mysqli_real_escape_string($this->koneksi, $data['nama']);
        $idlevel     = (int)$data['idlevel'];
        $keterangan  = mysqli_real_escape_string($this->koneksi, $data['keterangan']);
        $tahun_lulus = mysqli_real_escape_string($this->koneksi, $data['tahun_lulus']);
        $foto        = $this->handleUpload($file);

        $sql = "INSERT INTO produk (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
                VALUES ('$nama', $idlevel, '$keterangan', '$tahun_lulus', '$foto')";
        return mysqli_query($this->koneksi, $sql);
    }

    public function edit($id, $data, $file = null) {
        $id          = (int)$id;
        $nama        = mysqli_real_escape_string($this->koneksi, $data['nama']);
        $idlevel     = (int)$data['idlevel'];
        $keterangan  = mysqli_real_escape_string($this->koneksi, $data['keterangan']);
        $tahun_lulus = mysqli_real_escape_string($this->koneksi, $data['tahun_lulus']);

        // Jika ada foto baru di-upload
        if ($file && $file['size'] > 0) {
            $foto = $this->handleUpload($file);
        } else {
            $foto = mysqli_real_escape_string($this->koneksi, $data['foto_lama'] ?? '');
        }

        $sql = "UPDATE produk
                SET nama='$nama', idlevel=$idlevel, keterangan='$keterangan',
                    tahun_lulus='$tahun_lulus', foto_sekolah='$foto'
                WHERE id=$id";
        return mysqli_query($this->koneksi, $sql);
    }

    public function hapus($id) {
        $id = (int)$id;
        // Ambil nama foto dulu untuk hapus file
        $res = mysqli_query($this->koneksi, "SELECT foto_sekolah FROM produk WHERE id=$id LIMIT 1");
        if ($row = mysqli_fetch_assoc($res)) {
            $file_path = $this->uploadDir . $row['foto_sekolah'];
            if (!empty($row['foto_sekolah']) && file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        return mysqli_query($this->koneksi, "DELETE FROM produk WHERE id=$id");
    }

    private function handleUpload($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] === 0) {
            return '';
        }

        $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            return '';
        }

        $new_name  = 'school_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
        $dest      = $this->uploadDir . $new_name;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $new_name;
        }

        return '';
    }
}
?>
