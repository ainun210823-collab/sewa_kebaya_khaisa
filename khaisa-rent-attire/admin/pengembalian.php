
<?php
require '_header.php';

$err = '';

if (isset($_POST['kembali'])) {

    try {

        $pdo->beginTransaction();

        $sid = (int) $_POST['sewa_id'];

        $s = $pdo->prepare("
            SELECT *
            FROM sewa
            WHERE id = ?
            AND status IN ('booking', 'disewa')
            FOR UPDATE
        ");

        $s->execute([$sid]);

        $r = $s->fetch();

        if (!$r) {
            throw new Exception(
                'Transaksi tidak ditemukan atau sudah dikembalikan.'
            );
        }

        $denda = (float) $_POST['denda'];

        $pdo->prepare("
            INSERT INTO pengembalian(
                sewa_id,
                tgl_dikembalikan,
                denda,
                catatan
            )
            VALUES(?, ?, ?, ?)
        ")->execute([
            $sid,
            $_POST['tgl_dikembalikan'],
            $denda,
            trim($_POST['catatan'])
        ]);

        $pdo->prepare("
            UPDATE sewa
            SET status = 'dikembalikan'
            WHERE id = ?
        ")->execute([$sid]);

        $details = $pdo->prepare("
            SELECT baju_id, jumlah
            FROM detail_sewa
            WHERE sewa_id = ?
        ");

        $details->execute([$sid]);

        foreach ($details as $d) {

            $pdo->prepare("
                UPDATE baju
                SET stok = stok + ?,
                    kondisi = IF(? = 'rusak', 'rusak', kondisi)
                WHERE id = ?
            ")->execute([
                $d['jumlah'],
                $_POST['kondisi'],
                $d['baju_id']
            ]);

        }

        $pdo->commit();

        header('Location: pengembalian.php');
        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $err = $e->getMessage();
    }
}

$active = $pdo->query("
    SELECT s.*, p.nama
    FROM sewa s
    JOIN pelanggan p ON p.id = s.pelanggan_id
    WHERE s.status IN ('booking', 'disewa')
    ORDER BY s.tgl_kembali
")->fetchAll();

$history = $pdo->query("
    SELECT p.nama, s.kode_sewa, r.*
    FROM pengembalian r
    JOIN sewa s ON s.id = r.sewa_id
    JOIN pelanggan p ON p.id = s.pelanggan_id
    ORDER BY r.id DESC
")->fetchAll();
?>

<div class="admin-heading">
    <p class="eyebrow">RETURN MANAGEMENT</p>
    <h1>Pengembalian</h1>
</div>

<?php if ($err): ?>

    <div class="alert alert-danger">
        <?= e($err) ?>
    </div>

<?php endif; ?>

<div class="admin-panel mb-4">

    <h5>Catat pengembalian</h5>

    <form method="post" class="row g-3">

        <div class="col-md-4">

            <label class="form-label">
                Transaksi
            </label>

            <select class="form-select" name="sewa_id">

                <?php foreach ($active as $a): ?>

                    <option value="<?= $a['id'] ?>">
                        <?= e(
                            $a['kode_sewa'] . ' — ' .
                            $a['nama'] . ' (kembali ' .
                            $a['tgl_kembali'] . ')'
                        ) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-3">

            <label class="form-label">
                Tanggal dikembalikan
            </label>

            <input
                type="date"
                class="form-control"
                name="tgl_dikembalikan"
                value="<?= date('Y-m-d') ?>"
                required
            >

        </div>

        <div class="col-md-2">

            <label class="form-label">
                Denda (Rp)
            </label>

            <input
                type="number"
                min="0"
                class="form-control"
                name="denda"
                value="0"
            >

        </div>

        <div class="col-md-3">

            <label class="form-label">
                Kondisi outfit
            </label>

            <select class="form-select" name="kondisi">

                <option value="baik">
                    Baik
                </option>

                <option value="rusak">
                    Rusak
                </option>

            </select>

        </div>

        <div class="col-12">

            <textarea
                class="form-control"
                name="catatan"
                placeholder="Catatan pengembalian"
            ></textarea>

        </div>

        <div class="col-12">

            <button
                class="btn btn-dark"
                name="kembali"
            >
                Simpan pengembalian
            </button>

        </div>

    </form>

</div>

<div class="admin-panel">

    <h5>Riwayat pengembalian</h5>

    <table class="table">

        <thead>

            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Denda</th>
                <th>Catatan</th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($history as $h): ?>

                <tr>

                    <td>
                        <?= e($h['kode_sewa']) ?>
                    </td>

                    <td>
                        <?= e($h['nama']) ?>
                    </td>

                    <td>
                        <?= e($h['tgl_dikembalikan']) ?>
                    </td>

                    <td>
                        <?= rupiah($h['denda']) ?>
                    </td>

                    <td>
                        <?= e($h['catatan']) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php
require '_footer.php';
?>
