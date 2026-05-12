<?php
// auth.php — middleware autentikasi
// Include file ini di setiap halaman yang memerlukan login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit;
}
?>
