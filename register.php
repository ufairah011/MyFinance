<?php
session_start();

require_once __DIR__ . '/config/Database.php';

$database = new Database();
$db = $database->connect();

$pesan = "";
$jenisPesan = "";

$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if (empty($nama) || empty($email) || empty($password) || empty($konfirmasi)) {

        $pesan = "Semua kolom wajib diisi!";
        $jenisPesan = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Format email tidak valid!";
        $jenisPesan = "error";

    } elseif (strlen($password) < 8) {

        $pesan = "Password minimal 8 karakter!";
        $jenisPesan = "error";

    } elseif ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak cocok!";
        $jenisPesan = "error";

    } else {

        $cek = $db->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $cek->execute([$email]);

        if ($cek->fetch()) {

            $pesan = "Email sudah terdaftar!";
            $jenisPesan = "error";

        } else {

            $hashPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $db->prepare(
                "INSERT INTO users (nama, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $nama,
                $email,
                $hashPassword
            ]);

            $pesan = "Registrasi berhasil! Silakan login.";
            $jenisPesan = "success";

            $nama = "";
            $email = "";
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

            <h2>MyFinance</h2>
            <p>Buat Akun Pengelolaan Keuangan Pribadi</p>

            <?php if ($pesan !== ""): ?>
                <div class="pesan-register <?= htmlspecialchars($jenisPesan) ?>">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="<?= htmlspecialchars($nama) ?>"
                    required
                >

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="<?= htmlspecialchars($email) ?>"
                    required
                >

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >

                <label>Konfirmasi Password</label>
                <input
                    type="password"
                    name="konfirmasi"
                    placeholder="Ulangi password"
                    minlength="8"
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
