
<?php
require 'functions.php';

$cats = $pdo->query("
    SELECT *
    FROM kategori
")->fetchAll();

$cat = (int) ($_GET['kategori'] ?? 0);
$q = trim($_GET['q'] ?? '');

$sql = "
    SELECT b.*, k.nama_kategori
    FROM baju b
    LEFT JOIN kategori k ON k.id = b.kategori_id
    WHERE b.status = 'aktif'
";

$args = [];

if ($cat) {
    $sql .= " AND b.kategori_id = ?";
    $args[] = $cat;
}

if ($q) {
    $sql .= " AND b.nama LIKE ?";
    $args[] = "%$q%";
}

$sql .= " ORDER BY b.id DESC";

$st = $pdo->prepare($sql);
$st->execute($args);

$items = $st->fetchAll();
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Koleksi — Khaisa</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link href="assets/style.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar khaisa-nav">
        <div class="container">

            <a class="brand" href="index.php">
                khaisa<span>.</span>
            </a>

            <a href="index.php" class="text-link">
                ← Beranda
            </a>

        </div>
    </nav>

    <main class="container section-pad">

        <p class="eyebrow">THE COLLECTION</p>

        <h1 class="display-4">
            Find your <em>look.</em>
        </h1>

        <form class="row g-2 my-4">

            <div class="col-md-5">
                <input
                    class="form-control"
                    name="q"
                    value="<?= e($q) ?>"
                    placeholder="Cari nama outfit..."
                >
            </div>

            <div class="col-md-4">
                <select class="form-select" name="kategori">
                    <option value="0">
                        Semua kategori
                    </option>

                    <?php foreach ($cats as $c): ?>
                        <option
                            value="<?= $c['id'] ?>"
                            <?= $cat == $c['id'] ? 'selected' : '' ?>
                        >
                            <?= e($c['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-dark w-100">
                    Cari
                </button>
            </div>

        </form>

        <div class="row g-4">

            <?php foreach ($items as $b): ?>
                <div class="col-6 col-lg-3">

                    <a
                        class="product-card"
                        href="detail.php?id=<?= $b['id'] ?>"
                    >
                        <div class="product-image">

                            <img
                                src="<?= e($b['foto']) ?>"
                                alt=""
                            >

                            <span class="available">
                                <?= $b['stok'] > 0
                                    ? 'AVAILABLE'
                                    : 'UNAVAILABLE'
                                ?>
                            </span>

                        </div>

                        <div class="pt-3">

                            <small>
                                <?= e($b['nama_kategori']) ?>
                            </small>

                            <h5>
                                <?= e($b['nama']) ?>
                            </h5>

                            <p>
                                <?= rupiah($b['harga_sewa']) ?>
                                <small>/ hari</small>
                            </p>

                        </div>
                    </a>

                </div>
            <?php endforeach; ?>

            <?php if (!$items): ?>
                <p>
                    Belum ada outfit yang cocok dengan pencarianmu.
                </p>
            <?php endif; ?>

        </div>

    </main>

</body>
</html>
