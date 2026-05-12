<?php
// models/User.php — Model untuk tabel users dan admin
class UserModel {

    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    /**
     * Cari user berdasarkan username & password (MD5)
     * Cek dari tabel admin dulu, lalu users
     */
    public function findByCredentials($username, $password) {
        $username = mysqli_real_escape_string($this->koneksi, $username);
        $pass_md5 = md5($password);

        $sql = "SELECT id, username, nama, 'admin' AS role FROM admin
                WHERE username='$username' AND password='$pass_md5'
                UNION
                SELECT id, username, nama, role FROM users
                WHERE username='$username' AND password='$pass_md5'
                LIMIT 1";

        $result = mysqli_query($this->koneksi, $sql);
        return $result ? mysqli_fetch_assoc($result) : null;
    }

    /**
     * Ambil semua users
     */
    public function getAllUsers() {
        $result = mysqli_query($this->koneksi, "SELECT * FROM users ORDER BY id ASC");
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    /**
     * Tambah user baru
     */
    public function tambah($username, $password, $nama, $email = '', $role = 'user') {
        $username = mysqli_real_escape_string($this->koneksi, $username);
        $pass_md5 = md5($password);
        $nama     = mysqli_real_escape_string($this->koneksi, $nama);
        $email    = mysqli_real_escape_string($this->koneksi, $email);
        $role     = in_array($role, ['admin','user']) ? $role : 'user';

        $sql = "INSERT INTO users (username, password, nama, email, role)
                VALUES ('$username', '$pass_md5', '$nama', '$email', '$role')";
        return mysqli_query($this->koneksi, $sql);
    }
}
?>
