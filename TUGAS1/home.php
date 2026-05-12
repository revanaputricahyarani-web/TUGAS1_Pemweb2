<?php
// home.php — Profile dengan Card Horizontal Bootstrap
require_once 'koneksi.php';
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<!-- ==============================
     MAIN CONTENT AREA
     ============================== -->
<div class="container main-area">
    <div class="row g-4">

        <!-- SIDEBAR — 3 cols -->
        <div class="col-lg-3 col-md-4">
            <?php include 'sidebar.php'; ?>
        </div>

        <!-- MAIN — 9 cols -->
        <div class="col-lg-9 col-md-8">
            <div class="content-panel">

                <!-- Section Title -->
                <div class="section-title mb-4">
                    <h4><i class="fa fa-house me-2" style="color:var(--accent)"></i>Home — Profile Saya</h4>
                    <p>Selamat datang di portofolio digital saya</p>
                </div>

                <!-- Card Horizontal Bootstrap -->
                <div class="card profile-card flex-md-row mb-4">
                    <!-- Foto -->
                    <img src="img/img5.jpg"
                         class="card-img-left rounded-start"
                         alt="Foto Revana"
                         onerror="this.onerror=null;this.style.background='linear-gradient(135deg,rgba(247,37,133,0.95),rgba(255,113,206,0.95))';this.style.minHeight='220px';">
                    <div class="card-body">
                        <h3>Revana Putri Cahya Rani</h3>
                        <div class="subtitle">Mahasiswa Sistem Informasi</div>

                        <p class="text-muted mb-3" style="font-size:.9rem;">
                            Halo! Saya adalah mahasiswa Sistem Informasi Semester 2 Tahun Angkatan 2025 Saya mulai memiliki ketertarikan pada
                            <em>desain antarmuka</em>, dan teknologi terbaru tapi yang tidak rumit
                        </p>

                        <div class="mb-3">
                            <i class="fa fa-map-marker-alt me-2" style="color:var(--accent)"></i>
                            <small>Depok, Jawa Barat, Indonesia</small>
                        </div>
                        <div class="mb-3">
                            <i class="fa fa-envelope me-2" style="color:var(--accent)"></i>
                            <small>revanaputricahyarani@gmail.com</small>
                        </div>
                        <div class="mb-4">
                            <i class="fa fa-calendar me-2" style="color:var(--accent)"></i>
                            <small>Tersedia untuk berdiskusi&amp; kolaborasi sebagai teman</small>
                        </div>

                        <!-- Skill Tags -->
                        <div>
                            <span class="tag-pill">PHP</span>
                            <span class="tag-pill">MySQL</span>
                            <span class="tag-pill">Bootstrap</span>
                            <span class="tag-pill">JavaScript</span>
                            <span class="tag-pill">HTML/CSS</span>
                            <span class="tag-pill">Laravel</span>
                        </div>

                        <div class="mt-3">
                            <a href="about.php" class="btn btn-accent btn-sm me-2">
                                <i class="fa fa-user me-1"></i> About Me
                            </a>
                            <a href="contact.php" class="btn btn-dark-custom btn-sm">
                                <i class="fa fa-envelope me-1"></i> Kontak
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="row g-3 mt-2">
                    <div class="col-sm-4">
                        <div class="text-center p-3 rounded-3" style="background:linear-gradient(135deg,rgba(247,37,133,0.95),rgba(255,113,206,0.95));color:#fff;">
                            <div style="font-size:1.8rem;font-weight:900;font-family:'Playfair Display',serif;color:var(--accent)">14 Thn</div>
                            <div style="font-size:.78rem;letter-spacing:1px;text-transform:uppercase;opacity:.8">Tahun Belajar</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-center p-3 rounded-3" style="background:linear-gradient(135deg,rgba(255,113,206,0.95),rgba(247,37,133,0.95));color:#fff;">
                            <div style="font-size:1.8rem;font-weight:900;font-family:'Playfair Display',serif;">2+</div>
                            <div style="font-size:.78rem;letter-spacing:1px;text-transform:uppercase;opacity:.8">Proyek Selesai</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-center p-3 rounded-3" style="background:linear-gradient(135deg,rgba(255,93,158,0.95),rgba(247,37,133,0.95));color:#fff;">
                            <div style="font-size:1.8rem;font-weight:900;font-family:'Playfair Display',serif;">S1</div>
                            <div style="font-size:.78rem;letter-spacing:1px;text-transform:uppercase;opacity:.8">Sistem Informasi</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- END MAIN -->
    </div>
</div>

<?php include 'footer.php'; ?>
