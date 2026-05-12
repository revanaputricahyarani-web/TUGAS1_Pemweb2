<?php
// login.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_login'])) {
    header("Location: home.php");
    exit;
}

require_once 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $pass_md5 = md5($password);

        // Cek di tabel admin
        $sql = "SELECT id, username, password, nama, NULL as email, role, created_at FROM admin WHERE username='$username' AND password='$pass_md5'
                UNION
                SELECT id, username, password, nama, email, role, created_at FROM users WHERE username='$username' AND password='$pass_md5'
                LIMIT 1";
        $result = mysqli_query($koneksi, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['user_login'] = $row['username'];
            $_SESSION['nama']       = $row['nama'];
            $_SESSION['role']       = $row['role'];
            header("Location: home.php");
            exit;
        } else {
            $error = 'Username atau password salah. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portofolio Revana Putri Cahya Rani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <!-- Logo -->
        <div class="logo-area">
            <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#1a1a2e,#e94560);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem;color:#fff;">
                <i class="fa fa-code"></i>
            </div>
            <h2>Revana Putri Cahya Rani<span>.</span>web</h2>
            <p>Masuk ke panel portfolio Anda</p>
        </div>

        <!-- Alert Error -->
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="font-size:.85rem;border-radius:10px;">
                <i class="fa fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label" for="username">
                    <i class="fa fa-user me-1" style="color:var(--accent)"></i>Username
                </label>
                <input type="text" class="form-control" id="username" name="username"
                       placeholder="Masukkan username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">
                    <i class="fa fa-lock me-1" style="color:var(--accent)"></i>Password
                </label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePass"
                            onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password'">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-accent w-100 py-2" style="font-size:.95rem;letter-spacing:.5px;">
                <i class="fa fa-right-to-bracket me-2"></i>Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="home.php" style="font-size:.82rem;color:var(--muted);">
                <i class="fa fa-arrow-left me-1"></i>Kembali ke Home
            </a>
        </div>

        <!-- Default credentials hint -->
        <div class="mt-4 p-3 rounded-3" style="background:rgba(26,26,46,.04);font-size:.75rem;color:var(--muted);text-align:center;">
            <i class="fa fa-info-circle me-1"></i>
            Default: <strong>admin</strong> / <strong>admin123</strong> &nbsp;|&nbsp; <strong>revana_putri</strong> / <strong>user123</strong>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>