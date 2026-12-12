
<?php
require '_header.php';
$msg = '';

if (isset($_POST['save'])) {
    $id = (int)($_POST['id'] ?? 0);

    // Foto lama tetap digunakan jika tidak memilih foto baru
    $foto = trim($_POST['foto_lama'] ?? '');

    // Proses upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                $folder = '../uploads/';

                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $namaFile = uniqid('baju_') . '.' . $ext;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $namaFile)) {
                    $foto = 'uploads/' . $namaFile;
                } else {
                    die('Gagal menyimpan foto. Periksa folder uploads.');
                }
            } else {
                die('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            }
        } else {
            die('Terjadi kesalahan saat mengunggah foto.');
        }
    }

    $data = [
        (int)$_POST['kategori_id'],
        trim($_POST['nama']),
        trim($_POST['ukuran']),
        trim($_POST['warna']),
        (float)$_POST['harga_sewa'],
        (int)$_POST['stok'],
        $_POST['kondisi'],
        trim($_POST['deskripsi']),
        $foto
    ];

    if ($id) {
        $data[] = $id;
        $pdo->prepare("UPDATE baju SET kategori_id=?,nama=?,ukuran=?,warna=?,harga_sewa=?,stok=?,kondisi=?,deskripsi=?,foto=? WHERE id=?")->execute($data);
    } else {
        $pdo->prepare("INSERT INTO baju(kategori_id,nama,ukuran,warna,harga_sewa,stok,kondisi,deskripsi,foto) VALUES(?,?,?,?,?,?,?,?,?)")->execute($data);
    }

    header('Location: baju.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $pdo->prepare("UPDATE baju SET status='nonaktif' WHERE id=?")->execute([(int)$_GET['hapus']]);
    header('Location: baju.php');
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM baju WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}

$cats = $pdo->query("SELECT * FROM kategori")->fetchAll();
$items = $pdo->query("SELECT b.*,k.nama_kategori FROM baju b LEFT JOIN kategori k ON k.id=b.kategori_id WHERE b.status='aktif' ORDER BY b.id DESC")->fetchAll();
?>

<div class="admin-heading">
    <p class="eyebrow">INVENTORY</p>
    <h1>Stok Outfit</h1>
</div>

<div class="admin-panel mb-4">
    <h5><?=$edit ? 'Edit outfit' : 'Tambah outfit'?></h5>

    <form method="post" enctype="multipart/form-data" class="row g-3">

        <input type="hidden" name="id" value="<?=$edit['id'] ?? ''?>">
        <input type="hidden" name="foto_lama" value="<?=e($edit['foto'] ?? '')?>">

        <div class="col-md-6">
            <label class="form-label">Nama outfit</label>
            <input class="form-control" name="nama" required value="<?=e($edit['nama'] ?? '')?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Kategori</label>
            <select class="form-select" name="kategori_id">
                <?php foreach($cats as $c):?>
                    <option value="<?=$c['id']?>" <?=isset($edit['kategori_id']) && $edit['kategori_id']==$c['id'] ? 'selected' : ''?>>
                        <?=e($c['nama_kategori'])?>
                    </option>
                <?php endforeach;?>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Ukuran</label>
            <input class="form-control" name="ukuran" value="<?=e($edit['ukuran'] ?? '')?>" placeholder="S / M / L">
        </div>

        <div class="col-md-3">
            <label class="form-label">Warna</label>
            <input class="form-control" name="warna" value="<?=e($edit['warna'] ?? '')?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Harga / hari</label>
            <input type="number" class="form-control" name="harga_sewa" required value="<?=e($edit['harga_sewa'] ?? '')?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Stok</label>
            <input type="number" min="0" class="form-control" name="stok" value="<?=e($edit['stok'] ?? 1)?>">
        </div>

        <div class="col-md-4">
            <label class="form-label">Kondisi</label>
            <select class="form-select" name="kondisi">
                <?php foreach(['baik','laundry','rusak'] as $v):?>
                    <option <?=$v === ($edit['kondisi'] ?? 'baik') ? 'selected' : ''?>>
                        <?=$v?>
                    </option>
                <?php endforeach;?>
            </select>
        </div>

        <div class="col-md-8">
            <label class="form-label">Foto outfit</label>
            <input type="file" class="form-control" name="foto" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted">Format JPG, PNG, WEBP. Kosongkan jika tidak ingin mengganti foto.</small>

            <?php if(!empty($edit['foto'])):?>
                <div class="mt-2">
                    <p>Foto saat ini:</p>
                    <img src="../<?=e($edit['foto'])?>" width="120" style="border-radius:8px;">
                </div>
            <?php endif;?>
        </div>

        <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi"><?=e($edit['deskripsi'] ?? '')?></textarea>
        </div>

        <div class="col-12">
            <button class="btn btn-dark" name="save">Simpan outfit</button>
            <?php if($edit):?>
                <a href="baju.php" class="btn btn-outline-secondary">Batal</a>
            <?php endif;?>
        </div>

    </form>
</div>

<div class="admin-panel">
    <h5>Daftar outfit</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $b):?>
                    <tr>
                        <td><?=e($b['nama'])?></td>
                        <td><?=e($b['nama_kategori'])?></td>
                        <td><?=e($b['ukuran'])?></td>
                        <td><?=rupiah($b['harga_sewa'])?></td>
                        <td><?=$b['stok']?></td>
                        <td>
                            <a href="?edit=<?=$b['id']?>">Edit</a> ·
                            <a onclick="return confirm('Nonaktifkan outfit ini?')" href="?hapus=<?=$b['id']?>">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach;?>
            </tbody>
        </table>
    </div>
</div>

<?php require '_footer.php';?>
