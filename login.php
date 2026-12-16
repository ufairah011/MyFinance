<?php

require_once 'includes/bootstrap.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pesan = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $pesan = 'Email dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id, nama, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['email'] = $user['email'];

            header('Location: dashboard.php');
            exit;
        }

        $pesan = 'Email atau password salah.';
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MyFinance</title>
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
            <h1>Kelola Keuanganmu dengan Lebih Mudah</h1>
            <p>
                Catat pemasukan, pantau pengeluaran, dan
                wujudkan tujuan keuanganmu bersama MyFinance.
            </p>
        </div>

        <div class="auth-decoration decoration-one"></div>
        <div class="auth-decoration decoration-two"></div>
    </div>

    <div class="auth-form-section">

        <div class="auth-form-wrapper">

            <span class="auth-label">SELAMAT DATANG KEMBALI</span>

            <h2>Login ke Akunmu</h2>

            <p class="auth-description">
                Masukkan email dan password untuk melanjutkan.
            </p>

            <?php if ($pesan !== ''): ?>
                <div class="pesan-error">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <?= csrfField() ?>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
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
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="auth-button">
                    Login
                </button>

            </form>

            <p class="auth-switch">
                Belum punya akun?
                <a href="register.php">Daftar sekarang</a>
            </p>

        </div>

    </div>

</div>

</body>
</html>
