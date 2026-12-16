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
    } elseif (strlen($email) > 100) {
        $pesan = 'Email maksimal 100 karakter.';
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

            try {
                $stmt = $conn->prepare(
                    "INSERT INTO users (nama, email, password)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([$nama, $email, $hash]);

                $pesan = 'Registrasi berhasil. Silakan login.';
                $jenisPesan = 'success';

                $nama = '';
                $email = '';
            } catch (PDOException $e) {
                $pesan = 'Registrasi gagal. Silakan coba lagi.';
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
    <title>Registrasi - MyFinance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-container">

    <div class="auth-illustration">
        <div class="auth-brand">
            <span class="brand-icon">M</span>
            <span>MyFinance</span>
        </div>

        <div class="auth-illustration-content">
            <div class="wallet-icon">◈</div>
            <h1>Mulai Atur Keuanganmu Hari Ini</h1>
            <p>
                Bangun kebiasaan finansial yang lebih baik
                dengan mencatat dan merencanakan keuanganmu.
            </p>
        </div>

        <div class="auth-decoration decoration-one"></div>
        <div class="auth-decoration decoration-two"></div>
    </div>

    <div class="auth-form-section">

        <div class="auth-form-wrapper">

            <span class="auth-label">BUAT AKUN BARU</span>

            <h2>Daftar MyFinance</h2>

            <p class="auth-description">
                Isi data berikut untuk mulai menggunakan MyFinance.
            </p>

            <?php if ($pesan !== ''): ?>
                <div class="pesan-register <?= e($jenisPesan) ?>">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <?= csrfField() ?>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        placeholder="Masukkan nama lengkap"
                        value="<?= e($nama) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        placeholder="nama@email.com"
                        value="<?= e($email) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="konfirmasi">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="konfirmasi"
                        name="konfirmasi"
                        minlength="8"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="auth-button">
                    Buat Akun
                </button>

            </form>

            <p class="auth-switch">
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>
