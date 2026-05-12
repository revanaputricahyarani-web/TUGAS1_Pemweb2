<?php
// sidebar.php — 3 Grid, Bootstrap List Group
?>

<!-- ==============================
     SIDEBAR — 3 Grid (List Group)
     ============================== -->
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fa fa-compass" style="font-size:1.5rem;margin-bottom:.5rem;display:block;"></i>
        <h6>Navigasi</h6>
    </div>
    <ul class="list-group list-group-flush">
        <a href="home.php" class="list-group-item">
            <i class="fa fa-house"></i> Home
        </a>
        <a href="about.php" class="list-group-item">
            <i class="fa fa-user"></i> About Me
        </a>
        <a href="contact.php" class="list-group-item">
            <i class="fa fa-envelope"></i> Contact Me
        </a>

        <div class="list-group-item" style="color:rgba(255,255,255,.6); font-size:.75rem; letter-spacing:2px; text-transform:uppercase; padding:.7rem 1.3rem; background:linear-gradient(90deg,rgba(247,37,133,.15),rgba(255,113,206,.08)); font-weight:700; border:none; border-top:1px solid rgba(255,113,206,.2); border-bottom:1px solid rgba(255,113,206,.2);">
            <i class="fa fa-book-open" style="width:16px;font-size:.75rem;"></i> My Studies
        </div>

        <a href="jenis_list.php" class="list-group-item">
            <i class="fa fa-layer-group"></i> Level
        </a>
        <a href="produk_list.php" class="list-group-item">
            <i class="fa fa-book"></i> Studies
        </a>

        <div class="list-group-item" style="color:rgba(255,255,255,.6); font-size:.75rem; letter-spacing:2px; text-transform:uppercase; padding:.7rem 1.3rem; background:linear-gradient(90deg,rgba(247,37,133,.15),rgba(255,113,206,.08)); font-weight:700; border:none; border-top:1px solid rgba(255,113,206,.2); border-bottom:1px solid rgba(255,113,206,.2);">
            <i class="fa fa-user-gear" style="width:16px;font-size:.75rem;"></i> Account
        </div>

        <?php if (isset($_SESSION['user_login'])): ?>
            <a href="logout.php" class="list-group-item">
                <i class="fa fa-right-from-bracket"></i> Logout
            </a>
        <?php else: ?>
            <a href="login.php" class="list-group-item">
                <i class="fa fa-right-to-bracket"></i> Login
            </a>
        <?php endif; ?>
    </ul>
</aside>
<!-- END SIDEBAR -->
