<?php
require_once __DIR__ . '/config/Database.php';

session_start();

$database = new Database();
$db = $database->connect();

$pesan = "";
$jenisPesan = "";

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
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register MyFinance</title>
</head>
<body>

    <h2>Daftar Akun MyFinance</h2>

    <?php if ($pesan !== ""): ?>
        <p>
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" minlength="8" required>
        <br><br>

        <label>Konfirmasi Password</label><br>
        <input type="password" name="konfirmasi" minlength="8" required>
        <br><br>

        <button type="submit">Daftar</button>

    </form>

    <p>
        Sudah punya akun?
        <a href="login.php">Login di sini</a>
    </p>

</body>
</html>
