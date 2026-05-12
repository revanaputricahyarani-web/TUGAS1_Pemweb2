<?php
// menu.php — 12 Grid, Bootstrap Navbar
// Home | About Me | Contact Me | My Studies | Login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- ==============================
     MENU — 12 Grid (Navbar)
     ============================== -->
<nav class="navbar navbar-custom navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fa fa-code me-2" style="color:var(--accent)"></i>Revana<span>.</span>web
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                <li class="nav-item">
                    <a class="nav-link" href="home.php">
                        <i class="fa fa-house me-1 small"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        <i class="fa fa-user me-1 small"></i> About Me
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">
                        <i class="fa fa-envelope me-1 small"></i> Contact Me
                    </a>
                </li>

                <!-- My Studies Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fa fa-graduation-cap me-1 small"></i> My Studies
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="jenis_list.php">
                                <i class="fa fa-layer-group me-2 small"></i> Level
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="produk_list.php">
                                <i class="fa fa-book me-2 small"></i> Studies
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Login / Logout -->
                <?php if (isset($_SESSION['user_login'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fa fa-circle-user me-1"></i>
                            <?= htmlspecialchars($_SESSION['user_login']); ?>
                            <span class="user-badge"><?= htmlspecialchars($_SESSION['role'] ?? 'user'); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fa fa-right-from-bracket me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="fa fa-right-to-bracket me-1 small"></i> Login
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
<!-- END MENU -->
