
<?php
require 'functions.php';

$id = (int) ($_GET['id'] ?? 0);

$s = $pdo->prepare("
    SELECT b.*, k.nama_kategori
    FROM baju b
    LEFT JOIN kategori k ON k.id = b.kategori_id
    WHERE b.id = ?
    AND b.status = 'aktif'
");

$s->execute([$id]);

$b = $s->fetch();

if (!$b) {
    http_response_code(404);
    die('Outfit tidak ditemukan.');
}

$msg = "Halo Khaisa, saya tertarik menyewa " .
    $b['nama'] . " (" . $b['ukuran'] .
    "). Mohon info ketersediaan dan tanggal sewa.";
?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= e($b['nama']) ?> — Khaisa
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="assets/style.css"
        rel="stylesheet"
    >

</head>

<body>

    <nav class="navbar khaisa-nav">

        <div class="container">

            <a class="brand" href="index.php">
                khaisa<span>.</span>
            </a>

            <a href="koleksi.php" class="text-link">
                ← Koleksi
            </a>

        </div>

    </nav>

    <main class="container section-pad">

        <div class="row g-5">

            <div class="col-lg-6">

                <img
                    class="detail-img"
                    src="<?= e($b['foto']) ?>"
                    alt=""
                >

            </div>

            <div class="col-lg-5">

                <p class="eyebrow">
                    <?= e($b['nama_kategori']) ?>
                </p>

                <h1>
                    <?= e($b['nama']) ?>
                </h1>

                <h4 class="mt-3">

                    <?= rupiah($b['harga_sewa']) ?>

                    <small class="text-muted">
                        / hari
                    </small>

                </h4>

                <hr>

                <p>
                    <?= nl2br(e($b['deskripsi'])) ?>
                </p>

                <p>

                    <b>Ukuran:</b>
                    <?= e($b['ukuran']) ?>

                    <br>

                    <b>Warna:</b>
                    <?= e($b['warna']) ?>

                    <br>

                    <b>Ketersediaan:</b>

                    <?= $b['stok'] > 0
                        ? 'Tanyakan tanggal ke admin'
                        : 'Perlu konfirmasi'
                    ?>

                </p>

                <a
                    class="btn btn-dark btn-lg rounded-pill px-4 mt-3"
                    target="_blank"
                    href="<?= e(wa_link($msg)) ?>"
                >
                    Sewa via WhatsApp ↗
                </a>

            </div>

        </div>

    </main>

</body>

</html>
