
<?php
require '_header.php';

if (isset($_POST['nama'])) {

    $pdo->prepare("
        INSERT INTO pelanggan(nama, no_hp, alamat)
        VALUES(?, ?, ?)
    ")->execute([
        trim($_POST['nama']),
        trim($_POST['no_hp']),
        trim($_POST['alamat'])
    ]);

    header('Location: pelanggan.php');
    exit;
}

$rows = $pdo->query("
    SELECT *
    FROM pelanggan
    ORDER BY id DESC
")->fetchAll();
?>

<div class="admin-heading">
    <p class="eyebrow">CUSTOMER BOOK</p>
    <h1>Pelanggan</h1>
</div>

<div class="admin-panel mb-4">

    <h5>Tambah pelanggan</h5>

    <form method="post" class="row g-2">

        <div class="col-md-4">
            <input
                class="form-control"
                name="nama"
                placeholder="Nama lengkap"
                required
            >
        </div>

        <div class="col-md-3">
            <input
                class="form-control"
                name="no_hp"
                placeholder="Nomor WhatsApp"
                required
            >
        </div>

        <div class="col-md-3">
            <input
                class="form-control"
                name="alamat"
                placeholder="Alamat"
            >
        </div>

        <div class="col-md-2">
            <button class="btn btn-dark w-100">
                Simpan
            </button>
        </div>

    </form>

</div>

<div class="admin-panel">

    <table class="table">

        <thead>
            <tr>
                <th>Nama</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Terdaftar</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($rows as $r): ?>

                <tr>

                    <td>
                        <?= e($r['nama']) ?>
                    </td>

                    <td>
                        <?= e($r['no_hp']) ?>
                    </td>

                    <td>
                        <?= e($r['alamat']) ?>
                    </td>

                    <td>
                        <?= e($r['tgl_daftar']) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php
require '_footer.php';
?>
