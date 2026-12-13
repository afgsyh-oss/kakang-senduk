
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Voting Kakang Senduk Ponorogo</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- CSS Custom -->
    <link rel="stylesheet"
      href="assets/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="../index.php">
            <span class="brand-icon">KS</span>
            KAKANG SENDUK
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link active" href="../index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/kontestan.php">
                    Kontestan
                </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="klasemen.php">Klasemen</a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a href="../auth/login.php" class="btn btn-gold">
                        Login <i class="bi bi-arrow-right"></i>
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>


<!-- HERO SECTION -->

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">

            <div class="col-lg-7 hero-content">

                <span class="hero-label">
                    <i class="bi bi-award"></i>
                    PEMILIHAN DUTA WISATA DAERAH
                </span>

                <h1>
                    KAKANG & SENDUK<br>
                    <span class="gold-text">PONOROGO</span>
                </h1>

                <p class="hero-description">
                    Mengenal generasi muda berprestasi dan
                    potensi budaya serta pariwisata
                    Kabupaten Ponorogo.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="pages/kontestan.php" class="btn btn-gold btn-lg">
                        <i class="bi bi-people-fill me-2"></i>
                        Lihat Kontestan
                    </a>

                    <a href="klasemen.php"
                       class="btn btn-outline-light btn-lg">
                        <i class="bi bi-trophy me-2"></i>
                        Hasil Pemilihan
                    </a>
                </div>

                <div class="hero-footer mt-5">
                    <div>
                        <i class="bi bi-mask"></i>
                        Budaya Ponorogo
                    </div>

                    <div>
                        <i class="bi bi-building"></i>
                        Pariwisata
                    </div>

                    <div>
                        <i class="bi bi-people"></i>
                        Generasi Muda
                    </div>
                </div>

            </div>

            <div class="col-lg-5 hero-visual">
                <img
                src="assets/img/ilustrasi-kakang-senduk-hero.png"
                alt="Ilustrasi Kakang dan Senduk"
                class="hero-image">
            </div>

        </div>
    </div>
</section>


<!-- STATISTICS SECTION -->
<section class="statistics-section">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-label">INFORMASI PEMILIHAN</span>
            <h2>Ringkasan Pemilihan</h2>
            <p>
                Gambaran umum data pemilihan Kakang
                dan Senduk Ponorogo.
            </p>
        </div>

        <div class="row g-4 mt-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <h3>10</h3>
                    <p>Total Kontestan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-grid-fill"></i>
                    </div>

                    <h3>2</h3>
                    <p>Kategori Pemilihan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <h3>150</h3>
                    <p>Total Suara Simulasi</p>
                </div>
            </div>

        </div>

        <div class="text-center mt-5">
            <a href="pages/klasemen.php"
               class="btn btn-gold btn-lg">
                <i class="bi bi-trophy me-2"></i>
                Lihat Hasil Pemilihan
            </a>

            <p class="simulation-note mt-3">
                *Angka yang ditampilkan merupakan data simulasi.
            </p>
        </div>

    </div>
</section>


<!-- ABOUT SECTION -->
<section class="about-section py-5">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">TENTANG PEMILIHAN</span>

            <h2 class="section-title">
                Mengenal Kakang Senduk
            </h2>

            <p class="section-description">
                Ajang pemilihan generasi muda sebagai representasi
                budaya dan pariwisata Kabupaten Ponorogo.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="info-card">
                    <i class="bi bi-person-badge"></i>
                    <h4>Kakang</h4>
                    <p>
                        Mengenal calon duta wisata laki-laki
                        yang memiliki potensi dan prestasi.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <i class="bi bi-person-hearts"></i>
                    <h4>Senduk</h4>
                    <p>
                        Mengenal calon duta wisata perempuan
                        yang memiliki kreativitas dan wawasan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <i class="bi bi-hand-thumbs-up"></i>
                    <h4>Voting</h4>
                    <p>
                        Berikan dukungan kepada kontestan
                        pilihanmu melalui sistem voting.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>


<!-- CALL TO ACTION -->
<section class="cta-section py-5">

    <div class="container text-center">

        <h2>Siap Menentukan Pilihanmu?</h2>

        <p>
            Kenali para kontestan dan berikan dukunganmu.
        </p>

        <a href="pages/kontestan.php" class="btn btn-gold btn-lg">
            Mulai Sekarang
            <i class="bi bi-arrow-right ms-2"></i>
        </a>

    </div>

</section>

<!-- ABOUT SECTION -->
<section class="about-section" id="tentang">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-label">TENTANG PEMILIHAN</span>
            <h2>Mengenal Kakang Senduk</h2>
            <p>
                Generasi muda yang berperan dalam
                memperkenalkan budaya dan pariwisata Ponorogo.
            </p>
        </div>

        <div class="row g-4 mt-4">

            <!-- KAKANG -->
            <div class="col-md-4">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="bi bi-person-standing"></i>
                    </div>

                    <h4>Kakang Ponorogo</h4>

                    <p>
                        Representasi generasi muda yang turut
                        memperkenalkan budaya dan potensi
                        pariwisata Kabupaten Ponorogo.
                    </p>
                </div>
            </div>

            <!-- SENDUK -->
            <div class="col-md-4">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="bi bi-person-standing-dress"></i>
                    </div>

                    <h4>Senduk Ponorogo</h4>

                    <p>
                        Generasi muda yang berperan dalam
                        melestarikan budaya serta mempromosikan
                        potensi wisata daerah.
                    </p>
                </div>
            </div>

            <!-- HASIL -->
            <div class="col-md-4">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="bi bi-trophy"></i>
                    </div>

                    <h4>Hasil Pemilihan</h4>

                    <p>
                        Melihat informasi hasil pemilihan
                        dan perolehan suara melalui
                        aplikasi ini.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- FOOTER -->

<!-- FOOTER -->
<footer class="main-footer">
    <div class="container">

        <div class="row g-4">

            <!-- BRAND -->
            <div class="col-lg-5 col-md-6">
                <h4 class="footer-brand">
                    KAKANG & SENDUK
                    <span>PONOROGO</span>
                </h4>

                <p class="footer-description">
                    Media informasi dan simulasi pemilihan
                    Kakang dan Senduk Ponorogo sebagai
                    representasi generasi muda dalam
                    mengenalkan budaya dan pariwisata daerah.
                </p>
            </div>

            <!-- NAVIGATION -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Navigasi</h5>

                <ul class="footer-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="pages/kontestan.php">Kontestan</a></li>
                    <li><a href="pages/klasemen.php">Hasil Pemilihan</a></li>
                    <li><a href="auth/login.php">Login</a></li>
                </ul>
            </div>

            <!-- INFORMATION -->
            <div class="col-lg-4 col-md-6">
                <h5 class="footer-title">Informasi</h5>

                <p class="footer-description">
                    Proyek aplikasi pemilihan berbasis web
                    menggunakan PHP Native dan MySQL.
                </p>

                <span class="footer-tag">
                    <i class="bi bi-code-slash"></i>
                    Proyek Praktik Sekolah
                </span>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; <?php echo date("Y"); ?>
                Aplikasi Voting Kakang Senduk Ponorogo.
            </p>
            <p>Data pemilihan pada aplikasi ini dapat berupa simulasi.</p>
        </div>

    </div>
</footer>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
