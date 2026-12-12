
<?php
require '_header.php';

if (isset($_POST['nama'])) {

    $pdo->prepare("
        INSERT INTO kategori(nama_kategori) 
        VALUES(?)
    ")->execute([
        trim($_POST['nama'])
    ]);

    header('Location: kategori.php');
    exit;
}

if (isset($_GET['hapus'])) {

    $pdo->prepare("
        DELETE FROM kategori 
        WHERE id = ?
    ")->execute([
        (int) $_GET['hapus']
    ]);

    header('Location: kategori.php');
    exit;
}

$rows = $pdo->query("
    SELECT * 
    FROM kategori 
    ORDER BY id DESC
")->fetchAll();
?>

<div class="admin-heading">
    <p class="eyebrow">COLLECTION SETUP</p>
    <h1>Kategori</h1>
</div>

<div class="admin-panel mb-4">

    <form method="post" class="d-flex gap-2">

        <input 
            class="form-control" 
            name="nama" 
            placeholder="Nama kategori baru" 
            required
        >

        <button class="btn btn-dark">
            Tambah
        </button>

    </form>

</div>

<div class="admin-panel">

    <table class="table">

        <thead>
            <tr>
                <th>Nama kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($rows as $r): ?>

                <tr>

                    <td>
                        <?= e($r['nama_kategori']) ?>
                    </td>

                    <td>
                        <a 
                            onclick="return confirm('Hapus kategori?')" 
                            href="?hapus=<?= $r['id'] ?>"
                        >
                            Hapus
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php
require '_footer.php';
?>
