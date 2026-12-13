
<?php
require_once "../config/koneksi.php";

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data kontestan dari database
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM kontestan WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Jika data tidak ditemukan
if (!$data) {
    http_response_code(404);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Kontestan | Kakang Senduk Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            KAKANG <span>&</span> SENDUK
        </a>

        <a href="kontestan.php" class="btn btn-gold">
            Kembali
        </a>
    </div>
</nav>

<?php if (!$data): ?>

    <section class="candidate-detail-section">
        <div class="container text-center">
            <i class="bi bi-exclamation-circle display-1 text-warning"></i>
            <h2 class="mt-3">Kontestan Tidak Ditemukan</h2>
            <p>Data kontestan yang kamu cari tidak tersedia.</p>

            <a href="kontestan.php" class="btn btn-gold">
                Kembali ke Daftar Kontestan
            </a>
        </div>
    </section>

<?php else: ?>

    <section class="candidate-detail-section">
        <div class="container">

            <div class="detail-card">

                <div class="row g-0">

                    <!-- FOTO -->
                    <div class="col-lg-5">
                        <div class="detail-photo">

                            <?php if (!empty($data['foto'])): ?>

                                <img
                                    src="../uploads/<?php echo htmlspecialchars($data['foto']); ?>"
                                    alt="Foto <?php echo htmlspecialchars($data['nama']); ?>">

                            <?php else: ?>

                                <i class="bi bi-person-circle"></i>

                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- INFORMASI -->
                    <div class="col-lg-7">
                        <div class="detail-info">

                            <span class="candidate-category
                                <?php echo $data['kategori'] == 'Kakang'
                                    ? 'category-kakang'
                                    : 'category-senduk'; ?>">

                                <?php echo htmlspecialchars($data['kategori']); ?>

                            </span>

                            <h1>
                                <?php echo htmlspecialchars($data['nama']); ?>
                            </h1>

                            <p class="detail-number">
                                Nomor Peserta:
                                <strong>
                                    <?php echo htmlspecialchars($data['nomor_peserta']); ?>
                                </strong>
                            </p>

                            <p>
                                <i class="bi bi-building me-2"></i>
                                <?php echo htmlspecialchars($data['asal_instansi']); ?>
                            </p>

                            <hr>

                            <h5>Deskripsi Profil</h5>
                            <p>
                                <?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?>
                            </p>

                            <h5>Visi</h5>
                            <p>
                                <?php echo nl2br(htmlspecialchars($data['visi'])); ?>
                            </p>

                            <h5>Misi</h5>
                            <p>
                                <?php echo nl2br(htmlspecialchars($data['misi'])); ?>
                            </p>

                            <a href="kontestan.php" class="btn btn-detail mt-3">
                                <i class="bi bi-arrow-left me-2"></i>
                                Kembali ke Daftar
                            </a>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

<?php endif; ?>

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

</body>
</html>
