<?php
require_once __DIR__ . '/../functions.php';
wajib_login();

$page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Khaisa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body class="admin-body">

    <aside class="sidebar">

        <a class="brand text-white" href="index.php">
            khaisa<span>.</span>
        </a>

        <p class="sidebar-caption">MANAGEMENT</p>

        <a href="index.php">Overview</a>
        <a href="baju.php">Stok Outfit</a>
        <a href="kategori.php">Kategori</a>
        <a href="pelanggan.php">Pelanggan</a>
        <a href="sewa.php">Transaksi Sewa</a>
        <a href="pengembalian.php">Pengembalian</a>
        <a href="laporan.php">Laporan</a>

        <div class="sidebar-bottom">
            <small><?= e($_SESSION['admin']['nama']) ?></small>
            <a href="../logout.php">Logout ↗</a>
        </div>

    </aside>

    <main class="admin-main">

        <div class="admin-top">
            <span>KH AISA / ADMIN PANEL</span>
            <a href="../index.php" target="_blank">
                Lihat website ↗
            </a>
        </div>
