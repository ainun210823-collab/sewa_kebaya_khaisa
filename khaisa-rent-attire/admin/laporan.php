
<?php
require '_header.php';

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$s = $pdo->prepare("
    SELECT s.*, p.nama
    FROM sewa s
    JOIN pelanggan p ON p.id = s.pelanggan_id
    WHERE s.tgl_sewa BETWEEN ? AND ?
    AND s.status <> 'batal'
    ORDER BY s.tgl_sewa DESC
");

$s->execute([$from, $to]);

$rows = $s->fetchAll();

$total = array_sum(array_column($rows, 'total'));
?>

<div class="admin-heading">
    <p class="eyebrow">BUSINESS REPORT</p>
    <h1>Laporan Sewa</h1>
</div>

<div class="admin-panel mb-4">

    <form class="row g-2">

        <div class="col-md-4">
            <label class="form-label">
                Dari tanggal
            </label>

            <input
                type="date"
                class="form-control"
                name="from"
                value="<?= e($from) ?>"
            >
        </div>

        <div class="col-md-4">
            <label class="form-label">
                Sampai tanggal
            </label>

            <input
                type="date"
                class="form-control"
                name="to"
                value="<?= e($to) ?>"
            >
        </div>

        <div class="col-md-2 align-self-end">
            <button class="btn btn-dark w-100">
                Filter
            </button>
        </div>

        <div class="col-md-2 align-self-end">
            <button
                type="button"
                onclick="window.print()"
                class="btn btn-outline-dark w-100"
            >
                Cetak
            </button>
        </div>

    </form>

</div>

<div class="admin-panel">

    <div class="d-flex justify-content-between">
        <h5>Rekap transaksi</h5>

        <h5>
            <?= rupiah($total) ?>
        </h5>
    </div>

    <table class="table mt-3">

        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($rows as $r): ?>

                <tr>

                    <td>
                        <?= e($r['kode_sewa']) ?>
                    </td>

                    <td>
                        <?= e($r['nama']) ?>
                    </td>

                    <td>
                        <?= e($r['tgl_sewa']) ?>
                    </td>

                    <td>
                        <?= rupiah($r['total']) ?>
                    </td>

                    <td>
                        <?= e($r['status']) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php
require '_footer.php';
?>
