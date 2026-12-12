
<?php
require '_header.php';

$nB = $pdo->query("SELECT COUNT(*) FROM baju")->fetchColumn();

$nP = $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();

$nS = $pdo->query("
    SELECT COUNT(*) 
    FROM sewa 
    WHERE status IN ('booking','disewa')
")->fetchColumn();

$income = $pdo->query("
    SELECT COALESCE(SUM(total),0) 
    FROM sewa 
    WHERE MONTH(dibuat) = MONTH(CURRENT_DATE()) 
    AND YEAR(dibuat) = YEAR(CURRENT_DATE()) 
    AND status <> 'batal'
")->fetchColumn();

$recent = $pdo->query("
    SELECT s.*, p.nama 
    FROM sewa s 
    JOIN pelanggan p ON p.id = s.pelanggan_id 
    ORDER BY s.id DESC 
    LIMIT 6
")->fetchAll();
?>

<div class="admin-heading">
    <p class="eyebrow">YOUR BUSINESS AT A GLANCE</p>
    <h1>Dashboard</h1>
    <p class="text-muted">
        Ringkasan aktivitas Khaisa Rent Attire.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-3">
        <div class="stat-card">
            <small>Total outfit</small>
            <h2><?= $nB ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <small>Pelanggan</small>
            <h2><?= $nP ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <small>Sewa aktif</small>
            <h2><?= $nS ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <small>Pendapatan bulan ini</small>
            <h2 class="fs-4">
                <?= rupiah($income) ?>
            </h2>
        </div>
    </div>

</div>

<div class="admin-panel mt-4">

    <div class="d-flex justify-content-between">
        <h5>Transaksi terbaru</h5>
        <a href="sewa.php">Lihat semua</a>
    </div>

    <div class="table-responsive">

        <table class="table mt-3">

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Tanggal sewa</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($recent as $r): ?>

                    <tr>
                        <td><?= e($r['kode_sewa']) ?></td>

                        <td><?= e($r['nama']) ?></td>

                        <td><?= e($r['tgl_sewa']) ?></td>

                        <td><?= rupiah($r['total']) ?></td>

                        <td>
                            <span class="badge text-bg-light">
                                <?= e($r['status']) ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$recent): ?>

                    <tr>
                        <td colspan="5">
                            Belum ada transaksi.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php
require '_footer.php';
?>
