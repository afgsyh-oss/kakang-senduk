
<?php
// DATA SEMENTARA KONTESTAN
$kontestan = [
    [
        "id" => 1,
        "nomor" => "KS-001",
        "nama" => "Nama Kontestan 01",
        "kategori" => "Kakang",
        "instansi" => "Nama Sekolah / Instansi",
        "deskripsi" => "Deskripsi singkat mengenai kontestan Kakang."
    ],
    [
        "id" => 2,
        "nomor" => "KS-002",
        "nama" => "Nama Kontestan 02",
        "kategori" => "Kakang",
        "instansi" => "Nama Sekolah / Instansi",
        "deskripsi" => "Deskripsi singkat mengenai kontestan Kakang."
    ],
    [
        "id" => 3,
        "nomor" => "SS-001",
        "nama" => "Nama Kontestan 03",
        "kategori" => "Senduk",
        "instansi" => "Nama Sekolah / Instansi",
        "deskripsi" => "Deskripsi singkat mengenai kontestan Senduk."
    ],
    [
        "id" => 4,
        "nomor" => "SS-002",
        "nama" => "Nama Kontestan 04",
        "kategori" => "Senduk",
        "instansi" => "Nama Sekolah / Instansi",
        "deskripsi" => "Deskripsi singkat mengenai kontestan Senduk."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Kontestan | Kakang Senduk Ponorogo</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">

        <a class="navbar-brand fw-bold" href="../index.php">
            KAKANG <span>&</span> SENDUK
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarKontestan">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarKontestan">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="kontestan.php">Kontestan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="klasemen.php">Hasil Pemilihan</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-gold ms-lg-2" href="../auth/login.php">
                        Login
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- PAGE HEADER -->
<section class="candidate-header">
    <div class="container text-center">

        <span class="section-label">PESERTA PEMILIHAN</span>

        <h1>Daftar Kontestan</h1>

        <p>
            Kenali para calon Kakang dan Senduk
            yang menjadi bagian dari pemilihan duta wisata Ponorogo.
        </p>

    </div>
</section>


<!-- CANDIDATE LIST -->
<section class="candidate-section">
    <div class="container">

        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h3 class="candidate-title">Seluruh Kontestan</h3>
                <p class="text-muted mb-0">
                    Berikut merupakan data contoh untuk simulasi aplikasi.
                </p>
            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="candidate-total">
                    <i class="bi bi-people-fill"></i>
                    <?php echo count($kontestan); ?> Kontestan
                </span>
            </div>
        </div>


        <div class="row g-4">

            <?php foreach ($kontestan as $data): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="candidate-card">

                        <!-- FOTO SEMENTARA -->
                        <div class="candidate-photo">
                            <i class="bi bi-person-circle"></i>

                            <span class="candidate-number">
                                <?php echo htmlspecialchars($data["nomor"]); ?>
                            </span>
                        </div>

                        <div class="candidate-info">

                            <span class="candidate-category
                                <?php echo $data["kategori"] == "Kakang"
                                    ? "category-kakang"
                                    : "category-senduk"; ?>">

                                <?php echo htmlspecialchars($data["kategori"]); ?>

                            </span>

                            <h4>
                                <?php echo htmlspecialchars($data["nama"]); ?>
                            </h4>

                            <p class="candidate-school">
                                <i class="bi bi-building"></i>
                                <?php echo htmlspecialchars($data["instansi"]); ?>
                            </p>

                            <p class="candidate-description">
                                <?php echo htmlspecialchars($data["deskripsi"]); ?>
                            </p>

                            <div class="candidate-actions">

                                <a href="detail-kontestan.php?id=<?php echo $data["id"]; ?>"
                                   class="btn btn-detail">
                                    Lihat Detail
                                </a>

                                <a href="../auth/login.php"
                                   class="btn btn-vote">
                                    <i class="bi bi-check-circle"></i>
                                    Pilih
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- FOOTER -->
<footer class="main-footer">
    <div class="container">

        <div class="footer-bottom border-0 mt-0 pt-0">
            <p>
                &copy; <?php echo date("Y"); ?>
                Aplikasi Voting Kakang Senduk Ponorogo.
            </p>

            <p>Data kontestan merupakan data simulasi.</p>
        </div>

    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
