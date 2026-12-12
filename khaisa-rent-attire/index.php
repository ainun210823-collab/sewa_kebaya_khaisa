
<?php
require 'functions.php';

$items = $pdo->query("
    SELECT b.*, k.nama_kategori
    FROM baju b
    LEFT JOIN kategori k ON k.id = b.kategori_id
    WHERE b.status = 'aktif'
    AND b.kondisi = 'baik'
    ORDER BY b.id DESC
    LIMIT 8
")->fetchAll();

$cats = $pdo->query("
    SELECT *
    FROM kategori
    ORDER BY nama_kategori
")->fetchAll();
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Khaisa Rent Attire — Rent Your Moment</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <link href="assets/style.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top khaisa-nav">
        <div class="container">

            <a class="navbar-brand brand" href="index.php">
                khaisa<span>.</span>
            </a>

            <button
                class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#nav"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li>
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>

                    <li>
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>

                    <li>
                        <a class="nav-link" href="#collection">Koleksi</a>
                    </li>

                    <li>
                        <a class="nav-link" href="#how">Cara Sewa</a>
                    </li>

                    <li>
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>

                    <li>
                        <a
                            class="btn btn-dark rounded-pill px-4 ms-lg-2"
                            href="login.php"
                        >
                            Login Admin
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <header id="home" class="hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    <p class="eyebrow">DRESS UP • MAKE MEMORIES</p>

                    <h1>
                        Look stunning.<br>
                        <em>Rent effortlessly.</em>
                    </h1>

                    <p class="lead mt-4">
                        Temukan outfit istimewa untuk setiap momen.
                        Tampil percaya diri tanpa harus membeli.
                    </p>

                    <div class="d-flex gap-3 flex-wrap mt-4">
                        <a
                            class="btn btn-dark btn-lg rounded-pill px-4"
                            href="#collection"
                        >
                            Explore Collection
                        </a>

                        <a
                            class="btn btn-outline-dark btn-lg rounded-pill px-4"
                            href="<?= e(wa_link()) ?>"
                            target="_blank"
                        >
                            Chat WhatsApp
                        </a>
                    </div>

                    <div class="hero-note mt-5">
                        CURATED OUTFITS FOR YOUR SPECIAL DAYS
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="hero-photo">
                        <img
                            src="assets/khaisa1.jpg.jfif"
                            alt="Model mengenakan dress elegan"
                        >

                        <div class="photo-tag">
                            YOUR MOMENT, YOUR STYLE
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <section class="intro-strip">
        <div class="container d-flex justify-content-between flex-wrap gap-3">
            <span>✦ Curated collection</span>
            <span>✦ Clean & well-maintained</span>
            <span>✦ Easy rental process</span>
            <span>✦ Affordable elegance</span>
        </div>
    </section>

    <section id="about" class="section-pad">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <img
                        class="about-img"
                        src="assets/khaisa2.jpg.jfif"
                        alt="Fashion"
                    >
                </div>

                <div class="col-lg-5 offset-lg-1">
                    <p class="eyebrow">A LITTLE ABOUT US</p>

                    <h2>
                        Special looks for<br>
                        <em>special moments.</em>
                    </h2>

                    <p class="text-muted mt-4">
                        Khaisa Rent Attire hadir untuk membantu kamu
                        menemukan tampilan terbaik di setiap acara.
                        Pilih outfit favoritmu, tentukan tanggal, dan
                        biarkan kami membantu mempersiapkan momen spesialmu.
                    </p>

                    <a class="text-link" href="#how">
                        Kenali cara sewanya ↗
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section class="category-section section-pad">
        <div class="container">

            <div class="section-heading">
                <p class="eyebrow">FIND YOUR LOOK</p>
                <h2>Shop by <em>occasion</em></h2>
            </div>

            <div class="row g-3 mt-4">
                <?php foreach ($cats as $c): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a
                            class="category-card"
                            href="koleksi.php?kategori=<?= $c['id'] ?>"
                        >
                            <span>
                                <?= e($c['nama_kategori']) ?>
                            </span>

                            <small>EXPLORE ↗</small>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <section id="collection" class="section-pad">
        <div class="container">

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
                <div>
                    <p class="eyebrow">THE EDIT</p>
                    <h2>Our <em>collection</em></h2>
                </div>

                <a class="text-link" href="koleksi.php">
                    View all collection ↗
                </a>
            </div>

            <div class="row g-4 mt-2">
                <?php foreach ($items as $b): ?>
                    <div class="col-6 col-lg-3">
                        <a
                            class="product-card"
                            href="detail.php?id=<?= $b['id'] ?>"
                        >
                            <div class="product-image">
                                <img
                                    src="<?= e($b['foto'] ?: 'assets/placeholder.svg') ?>"
                                    alt="<?= e($b['nama']) ?>"
                                >

                                <span class="available">
                                    AVAILABLE
                                </span>
                            </div>

                            <div class="pt-3">
                                <small>
                                    <?= e($b['nama_kategori'] ?? 'Collection') ?>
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
            </div>

        </div>
    </section>

    <section id="how" class="how-section section-pad">
        <div class="container">

            <div class="section-heading text-center">
                <p class="eyebrow">SIMPLE & EASY</p>
                <h2>How to <em>rent</em></h2>
            </div>

            <div class="row g-4 mt-4">
                <?php
                $steps = [
                    [
                        '01',
                        'Choose your outfit',
                        'Temukan outfit yang paling kamu suka.'
                    ],
                    [
                        '02',
                        'Book your date',
                        'Hubungi admin dan konfirmasi tanggal sewa.'
                    ],
                    [
                        '03',
                        'Fitting & payment',
                        'Atur fitting, lalu selesaikan pembayaran.'
                    ],
                    [
                        '04',
                        'Enjoy your moment',
                        'Ambil outfit dan kembalikan sesuai jadwal.'
                    ]
                ];

                foreach ($steps as $s):
                ?>
                    <div class="col-6 col-lg-3">
                        <div class="step">
                            <span><?= $s[0] ?></span>

                            <h5><?= $s[1] ?></h5>

                            <p><?= $s[2] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <section class="quote-section">
        <div class="container text-center">
            <p class="eyebrow">KHAISA RENT ATTIRE</p>

            <h2>
                “Wear the moment.<br>
                <em>Keep the memory.”</em>
            </h2>
        </div>
    </section>

    <section id="contact" class="contact-section section-pad">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7">
                    <p class="eyebrow">LET'S CONNECT</p>

                    <h2>
                        Ready for your<br>
                        <em>next occasion?</em>
                    </h2>

                    <p class="text-muted mt-3">
                        Tanyakan ketersediaan outfit dan jadwal fitting
                        melalui WhatsApp.
                    </p>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <a
                        class="btn btn-dark btn-lg rounded-pill px-5"
                        href="<?= e(wa_link()) ?>"
                        target="_blank"
                    >
                        Contact us on WhatsApp ↗
                    </a>

                    <p class="mt-3 small text-muted">
                        Instagram · @sewakebaya.khaisaja
                    </p>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <div class="container d-flex justify-content-between flex-wrap gap-3">

            <a class="brand text-white" href="#">
                khaisa<span>.</span>
            </a>

            <small>
                © <?= date('Y') ?> Khaisa Rent Attire. All rights reserved.
            </small>

            <a href="login.php" class="small text-white-50">
                Admin
            </a>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
