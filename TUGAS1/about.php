<?php
// about.php — Accordion Bootstrap (Hobby, Favorite Menu, Pengalaman Organisasi)
require_once 'koneksi.php';
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container main-area">
    <div class="row g-4">

        <div class="col-lg-3 col-md-4">
            <?php include 'sidebar.php'; ?>
        </div>

        <div class="col-lg-9 col-md-8">
            <div class="content-panel">

                <div class="section-title mb-4">
                    <h4><i class="fa fa-user me-2" style="color:var(--accent)"></i>About Me</h4>
                    <p>Kenali lebih dekat tentang saya</p>
                </div>

                <!-- Accordion Bootstrap -->
                <div class="accordion" id="aboutAccordion">

                    <!-- 1. Hobby -->
                    <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="hobbyHead">
                            <button class="accordion-button rounded-3" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#hobbyCollapse">
                                <i class="fa fa-gamepad me-3" style="color:var(--accent)"></i>
                                <strong>Hobby &amp; Minat</strong>
                            </button>
                        </h2>
                        <div id="hobbyCollapse" class="accordion-collapse collapse show"
                             data-bs-parent="#aboutAccordion">
                            <div class="accordion-body bg-light">
                                <div class="row g-3">
                                    <?php
                                    $hobbies = [
                                        ['fa-kitchen-set',    'Memasak',        'Selalu membuat beraneka ragam masakan rumahan atau membuat beberapa bolu di waktu luang.'],
                                        ['fa-gamepad', 'Gaming',        'Bermain game strategi dan RPG di waktu luang untuk refreshing.'],
                                        ['fa-camera',  'Fotografi',     'Mengabadikan momen dan keindahan alam sekitar dengan kamera.'],
                                        ['fa-book',    'Membaca',       'Buku cerita anak-anak, dan novel fiksi ilmiah.'],
                                        ['fa-music',   'Musik',         'Mendengarkan berbagai genre musik saat belajar dan bersantai.'],
                                        ['fa-bed', 'Tidur',     'Suka ketiduran jika ngantuk dan itu juga bentuk untuk menjaga kesehatan.'],
                                    ];
                                    foreach ($hobbies as $h): ?>
                                        <div class="col-sm-4">
                                            <div class="p-3 rounded-3 text-center" style="background:#fff;border:1.5px solid var(--border);">
                                                <i class="fa <?= $h[0] ?> fa-2x mb-2" style="color:var(--accent)"></i>
                                                <div style="font-weight:600;font-size:.88rem;"><?= $h[1] ?></div>
                                                <div style="font-size:.78rem;color:var(--muted);margin-top:.3rem;"><?= $h[2] ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Favorite Menu (Makanan) -->
                    <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="foodHead">
                            <button class="accordion-button collapsed rounded-3" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#foodCollapse">
                                <i class="fa fa-utensils me-3" style="color:var(--accent)"></i>
                                <strong>Favorite Menu</strong>
                            </button>
                        </h2>
                        <div id="foodCollapse" class="accordion-collapse collapse"
                             data-bs-parent="#aboutAccordion">
                            <div class="accordion-body bg-light">
                                <div class="row g-3">
                                    <?php
                                    $foods = [
                                        ['🍜', 'Mie Ayam',      'Pilihan utama saat lapar — mie ayam bakso favorit dari warung langganan.'],
                                        ['🍚', 'Nasi Goreng',   'Klasik Indonesia yang tidak pernah gagal, terutama versi kampung.'],
                                        ['🥤', 'Es Teh Manis',  'Minuman wajib setiap makan, lebih enak dari kopi di siang hari.'],
                                        ['🍗', 'Ayam Geprek',   'Level pedas 3 dengan sambal bawang — favorit saat makan siang.'],
                                        ['🍕', 'Pizza',         'Sesekali makan pizza sebagai treat diri sendiri setelah deadline.'],
                                        ['🍦', 'Es Krim',       'Penutup makan terbaik, terutama rasa cokelat dan vanilla.'],
                                    ];
                                    foreach ($foods as $f): ?>
                                        <div class="col-sm-4">
                                            <div class="p-3 rounded-3 text-center" style="background:#fff;border:1.5px solid var(--border);">
                                                <div style="font-size:2rem;margin-bottom:.4rem;"><?= $f[0] ?></div>
                                                <div style="font-weight:600;font-size:.88rem;"><?= $f[1] ?></div>
                                                <div style="font-size:.78rem;color:var(--muted);margin-top:.3rem;"><?= $f[2] ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Pengalaman Organisasi -->
                    <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="orgHead">
                            <button class="accordion-button collapsed rounded-3" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#orgCollapse">
                                <i class="fa fa-people-group me-3" style="color:var(--accent)"></i>
                                <strong>Pengalaman Organisasi</strong>
                            </button>
                        </h2>
                        <div id="orgCollapse" class="accordion-collapse collapse"
                             data-bs-parent="#aboutAccordion">
                            <div class="accordion-body bg-light">
                                <?php
                                $orgs = [
                                    ['2019-2021', 'Pramuka Sekolah', 'Anggota', 'Menjadi anggota yang dilatih untuk berkemimpinan dan tangguh.'],
                                    ['2019–2020', 'Taekwondo', 'Murid', 'Melatih ketahanan tubuh dam menghadapi serangan dari lawan.'],
                                    ['2022-2023', 'Paskibra', 'Anggota', 'Melatih diri menjadi anggota dalam pasukan baris berbaris.'],
                                    ['2024-2025', 'Paskibra', 'Asisten Pelatih', 'Membantu anggota melatih diribaris berbaris untuk dikirim ke paskibra kecamatan hingga tingkat kabupaten di Bogor.'],
                            
                                ];
                                foreach ($orgs as $o): ?>
                                    <div class="d-flex align-items-start mb-3 p-3 rounded-3" style="background:#fff;border-left:4px solid var(--accent);">
                                        <div class="me-3 text-center" style="min-width:90px;">
                                            <span class="badge" style="background:var(--accent2);color:#fff;font-size:.72rem;border-radius:20px;padding:.35rem .75rem;"><?= $o[0] ?></span>
                                        </div>
                                        <div>
                                            <div style="font-weight:700;font-size:.92rem;color:var(--primary);"><?= $o[1] ?></div>
                                            <div style="color:var(--accent);font-size:.8rem;font-weight:600;margin:.2rem 0;"><?= $o[2] ?></div>
                                            <div style="font-size:.82rem;color:var(--muted);"><?= $o[3] ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Skill Teknis -->
                    
                                    
                            </div>
                        </div>
                    </div>

                </div><!-- END Accordion -->

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
