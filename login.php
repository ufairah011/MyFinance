<?php
session_start();

require_once __DIR__ . '/config/Database.php';

$database = new Database();
$db = $database->connect();

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $pesan = "Email dan password wajib diisi!";

    } else {

        $stmt = $db->prepare(
            "SELECT id, nama, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama"] = $user["nama"];
            $_SESSION["email"] = $user["email"];

            header("Location: dashboard.php");
            exit;

        } else {

            $pesan = "Email atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login MyFinance</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="login-container">
        <div class="login-card">

            <h2>MyFinance</h2>
            <p>Aplikasi Pengelolaan Keuangan Pribadi</p>

            <?php if ($pesan !== ""): ?>
                <div class="pesan-error">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>

                <button type="submit">Login</button>

            </form>

            <p>
                Belum punya akun?
                <a href="register.php">Daftar di sini</a>
            </p>

        </div>
    </div>

</body>
</html>
