
<?php
require '_header.php';

$err = '';

if (isset($_POST['buat'])) {

    try {

        $pdo->beginTransaction();

        $pid = (int) $_POST['pelanggan_id'];
        $bid = (int) $_POST['baju_id'];
        $jumlah = max(1, (int) $_POST['jumlah']);

        $tgl1 = $_POST['tgl_sewa'];
        $tgl2 = $_POST['tgl_kembali'];

        if ($tgl2 < $tgl1) {
            throw new Exception(
                'Tanggal kembali tidak boleh sebelum tanggal sewa.'
            );
        }

        $s = $pdo->prepare("
            SELECT *
            FROM baju
            WHERE id = ?
            AND status = 'aktif'
            AND kondisi = 'baik'
            FOR UPDATE
        ");

        $s->execute([$bid]);

        $b = $s->fetch();

        if (!$b || $b['stok'] < $jumlah) {
            throw new Exception(
                'Stok outfit tidak mencukupi.'
            );
        }

        $days = (
            new DateTime($tgl1)
        )->diff(
            new DateTime($tgl2)
        )->days + 1;

        $total = $b['harga_sewa'] * $jumlah * $days;

        $kode = 'KHA-' . date('ymd') . '-' .
            strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $pdo->prepare("
            INSERT INTO sewa(
                kode_sewa,
                pelanggan_id,
                admin_id,
                tgl_sewa,
                tgl_kembali,
                total,
                dp,
                status
            )
            VALUES(?, ?, ?, ?, ?, ?, ?, 'booking')
        ")->execute([
            $kode,
            $pid,
            $_SESSION['admin']['id'],
            $tgl1,
            $tgl2,
            $total,
            (float) $_POST['dp']
        ]);

        $sid = $pdo->lastInsertId();

        $pdo->prepare("
            INSERT INTO detail_sewa(
                sewa_id,
                baju_id,
                jumlah,
                harga,
                subtotal
            )
            VALUES(?, ?, ?, ?, ?)
        ")->execute([
            $sid,
            $bid,
            $jumlah,
            $b['harga_sewa'],
            $total
        ]);

        $pdo->prepare("
            UPDATE baju
            SET stok = stok - ?
            WHERE id = ?
        ")->execute([
            $jumlah,
            $bid
        ]);

        $pdo->commit();

        header('Location: sewa.php');
        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $err = $e->getMessage();
    }
}

$customers = $pdo->query("
    SELECT *
    FROM pelanggan
    ORDER BY nama
")->fetchAll();

$clothes = $pdo->query("
    SELECT *
    FROM baju
    WHERE status = 'aktif'
    AND kondisi = 'baik'
    AND stok > 0
")->fetchAll();

$rows = $pdo->query("
    SELECT s.*, p.nama
    FROM sewa s
    JOIN pelanggan p ON p.id = s.pelanggan_id
    ORDER BY s.id DESC
")->fetchAll();
?>

<div class="admin-heading">
    <p class="eyebrow">RENTAL ORDERS</p>
    <h1>Transaksi Sewa</h1>
</div>

<?php if ($err): ?>

    <div class="alert alert-danger">
        <?= e($err) ?>
    </div>

<?php endif; ?>

<div class="admin-panel mb-4">

    <h5>Buat transaksi baru</h5>

    <?php if (!$customers): ?>

        <p class="text-muted">
            Tambahkan pelanggan terlebih dahulu.
        </p>

    <?php else: ?>

        <form method="post" class="row g-3">

            <div class="col-md-4">

                <label class="form-label">
                    Pelanggan
                </label>

                <select class="form-select" name="pelanggan_id">

                    <?php foreach ($customers as $c): ?>

                        <option value="<?= $c['id'] ?>">
                            <?= e($c['nama']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Outfit
                </label>

                <select class="form-select" name="baju_id">

                    <?php foreach ($clothes as $b): ?>

                        <option value="<?= $b['id'] ?>">
                            <?= e($b['nama']) ?>
                            — <?= rupiah($b['harga_sewa']) ?>/hari
                            (stok <?= $b['stok'] ?>)
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-2">

                <label class="form-label">
                    Jumlah
                </label>

                <input
                    class="form-control"
                    type="number"
                    min="1"
                    name="jumlah"
                    value="1"
                >

            </div>

            <div class="col-md-2">

                <label class="form-label">
                    DP
                </label>

                <input
                    class="form-control"
                    type="number"
                    min="0"
                    name="dp"
                    value="0"
                >

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Tanggal sewa
                </label>

                <input
                    class="form-control"
                    type="date"
                    name="tgl_sewa"
                    required
                >

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Tanggal kembali
                </label>

                <input
                    class="form-control"
                    type="date"
                    name="tgl_kembali"
                    required
                >

            </div>

            <div class="col-12">

                <button
                    class="btn btn-dark"
                    name="buat"
                >
                    Simpan transaksi
                </button>

            </div>

        </form>

    <?php endif; ?>

</div>

<div class="admin-panel">

    <h5>Riwayat transaksi</h5>

    <div class="table-responsive">

        <table class="table">

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Periode</th>
                    <th>Total</th>
                    <th>DP</th>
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
                            —
                            <?= e($r['tgl_kembali']) ?>
                        </td>

                        <td>
                            <?= rupiah($r['total']) ?>
                        </td>

                        <td>
                            <?= rupiah($r['dp']) ?>
                        </td>

                        <td>
                            <?= e($r['status']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php
require '_footer.php';
?>
