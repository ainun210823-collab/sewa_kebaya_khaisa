
<?php
require 'functions.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $s = $pdo->prepare("
        SELECT *
        FROM admins
        WHERE username = ?
    ");

    $s->execute([
        trim($_POST['username'] ?? '')
    ]);

    $a = $s->fetch();

    if (
        $a &&
        password_verify(
            $_POST['password'] ?? '',
            $a['password']
        )
    ) {
        $_SESSION['admin'] = [
            'id' => $a['id'],
            'nama' => $a['nama'],
            'level' => $a['level']
        ];

        header('Location: admin/index.php');
        exit;
    }

    $err = 'Username atau password salah.';
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin — Khaisa</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link href="assets/style.css" rel="stylesheet">
</head>

<body class="login-page">

    <div class="login-card">

        <a class="brand" href="index.php">
            khaisa<span>.</span>
        </a>

        <p class="eyebrow mt-4">
            ADMIN ACCESS
        </p>

        <h2>Welcome back.</h2>

        <p class="text-muted">
            Masuk untuk mengelola rental.
        </p>

        <?php if ($err): ?>
            <div class="alert alert-danger">
                <?= e($err) ?>
            </div>
        <?php endif; ?>

        <form method="post">

            <label class="form-label">
                Username
            </label>

            <input
                class="form-control mb-3"
                name="username"
                required
            >

            <label class="form-label">
                Password
            </label>

            <input
                class="form-control mb-4"
                type="password"
                name="password"
                required
            >

            <button class="btn btn-dark w-100 rounded-pill">
                Login
            </button>

        </form>

        <p class="small text-muted mt-3">
            
        </p>

        <a href="index.php" class="small text-link">
            ← Kembali ke website
        </a>

    </div>

</body>
</html>
