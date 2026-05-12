<?php
// contact.php — Card Groups Bootstrap (icon sosmed, keterangan, link)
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
                    <h4><i class="fa fa-envelope me-2" style="color:var(--accent)"></i>Contact Me</h4>
                    <p>Temukan saya di berbagai platform digital</p>
                </div>

                <!-- Card Group -->
                <?php
                $contacts = [
                    [
                        'class'    => 'ig',
                        'icon'     => 'fa-brands fa-instagram',
                        'name'     => 'Instagram',
                        'handle'   => '@vaaptrchrn_',
                        'desc'     => 'Follow untuk menambah followers.',
                        'link'     => 'https://instagram.com/vaaptrchrn_',
                        'btn_text' => 'Follow',
                    ],
                    [
                        'class'    => 'wa',
                        'icon'     => 'fa-brands fa-whatsapp',
                        'name'     => 'WhatsApp',
                        'handle'   => '+62 895-1218-0142',
                        'desc'     => 'Hubungi langsung via WhatsApp untuk diskusi atau berbincang.',
                        'link'     => 'https://wa.me/6289512180142',
                        'btn_text' => 'Chat',
                    ],
                    [
                        'class'    => 'li',
                        'icon'     => 'fa-brands fa-linkedin',
                        'name'     => 'LinkedIn',
                        'handle'   => 'Revana Putri Cahya Rani',
                        'desc'     => 'Connect di LinkedIn untuk networking profesional dan info lainnya.',
                        'link'     => 'https://linkedin.com/in/revanaputricahyarani',
                        'btn_text' => 'Connect',
                    ],
                    
                ];
                ?>

                <div class="row g-4">
                    <?php foreach ($contacts as $c): ?>
                        <div class="col-sm-6 col-lg-4">
                            <div class="contact-card h-100">
                                <!-- Icon -->
                                <div class="icon-wrap <?= $c['class'] ?>">
                                    <i class="<?= $c['icon'] ?>"></i>
                                </div>
                                <!-- Name -->
                                <h6 class="mb-1" style="font-family:'DM Sans',sans-serif;font-weight:700;"><?= $c['name'] ?></h6>
                                <!-- Handle -->
                                <div style="font-size:.8rem;color:var(--accent);font-weight:600;margin-bottom:.6rem;"><?= $c['handle'] ?></div>
                                <!-- Description -->
                                <p style="font-size:.82rem;color:var(--muted);line-height:1.5;flex:1;"><?= $c['desc'] ?></p>
                                <!-- Link -->
                                <a href="<?= $c['link'] ?>" target="_blank" class="btn btn-accent btn-sm mt-3">
                                    <i class="<?= $c['icon'] ?> me-1"></i> <?= $c['btn_text'] ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Extra info -->
                <div class="alert mt-4" style="background:rgba(15,52,96,.06);border:1.5px solid rgba(15,52,96,.15);border-radius:12px;">
                    <i class="fa fa-clock me-2" style="color:var(--accent2)"></i>
                    <strong>Jam Aktif:</strong> Senin – Jumat, 08.00 – 20.00 WIB.
                    Biasanya membalas dalam <strong>1×24 jam</strong>.
                </div>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
