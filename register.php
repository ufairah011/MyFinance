<?php

require_once 'includes/bootstrap.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pesan = '';
$jenisPesan = '';
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $email === '' || $password === '' || $konfirmasi === '') {

        $pesan = 'Semua kolom wajib diisi.';
        $jenisPesan = 'error';

    } elseif (strlen($nama) > 100) {

        $pesan = 'Nama maksimal 100 karakter.';
        $jenisPesan = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = 'Format email tidak valid.';
        $jenisPesan = 'error';

    } elseif (strlen($email) > 150) {

        $pesan = 'Email terlalu panjang.';
        $jenisPesan = 'error';

    } elseif (strlen($password) < 8) {

        $pesan = 'Password minimal 8 karakter.';
        $jenisPesan = 'error';

    } elseif ($password !== $konfirmasi) {

        $pesan = 'Konfirmasi password tidak cocok.';
        $jenisPesan = 'error';

    } else {

        $cek = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $cek->execute([$email]);

        if ($cek->fetch()) {

            $pesan = 'Email sudah terdaftar.';
            $jenisPesan = 'error';

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (nama, email, password)
                      VALUES (?, ?, ?)";

            $stmt = $conn->prepare($query);

            try {

                $stmt->execute([
                    $nama,
                    $email,
                    $hash
                ]);

                $pesan = 'Registrasi berhasil. Silakan login.';
                $jenisPesan = 'success';

                $nama = '';
                $email = '';

            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    $pesan = 'Email sudah terdaftar.';
                } else {
                    $pesan = 'Registrasi gagal. Silakan coba lagi.';
                }

                $jenisPesan = 'error';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi MyFinance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <h2>Daftar MyFinance</h2>

        <p>Buat akun untuk mulai mengelola keuangan.</p>

        <?php if ($pesan !== ''): ?>

            <div class="pesan-register <?= e($jenisPesan) ?>">
                <?= e($pesan) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <?= csrfField() ?>

            <label>Nama Lengkap</label>

            <input
                type="text"
                name="nama"
                maxlength="100"
                placeholder="Masukkan nama"
                value="<?= e($nama) ?>"
                required
            >

            <label>Email</label>

            <input
                type="email"
                name="email"
                maxlength="150"
                placeholder="Masukkan email"
                value="<?= e($email) ?>"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                minlength="8"
                placeholder="Minimal 8 karakter"
                required
            >

            <label>Konfirmasi Password</label>

            <input
                type="password"
                name="konfirmasi"
                minlength="8"
                placeholder="Ulangi password"
                required
            >

            <button type="submit">Daftar</button>

        </form>

        <p>
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </p>

    </div>

</div>

</body>
</html>
