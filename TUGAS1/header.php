<?php
// header.php — 12 grid, Bootstrap Carousel
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Revana</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="wrapper">

<!-- ==============================
     HEADER — 12 Grid (Carousel)
     ============================== -->
<header class="col-12">
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="img/img1.jpg" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption d-block">
                    <span class="badge-accent"><i class="fa fa-star me-1"></i> Welcome</span>
                    <h2>Halo, Saya Revana Putri Cahya Rani</h2>
                    <p>Mahasiswa Sistem Informasi </p>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="img/img2.jpg" class="d-block w-100" alt="Slide 2">
                <div class="carousel-caption d-block">
                    <span class="badge-accent"><i class="fa fa-code me-1"></i> Projects</span>
                    <h2>Portofolio Digital</h2>
                    <p>Karya &amp; Pengalaman dalam Teknologi</p>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="img/img3.jpg" class="d-block w-100" alt="Slide 3">
                <div class="carousel-caption d-block">
                    <span class="badge-accent"><i class="fa fa-graduation-cap me-1"></i> Education</span>
                    <h2>Riwayat Pendidikan</h2>
                    <p>Perjalanan Akademik dari TK hingga Universitas</p>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</header>
<!-- END HEADER -->
