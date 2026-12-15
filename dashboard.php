
<?php
session_start();

// Memastikan pengguna sudah login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Mengambil data pengguna dari Session
$nama = $_SESSION["nama"] ?? "Pengguna";
$email = $_SESSION["email"] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard MyFinance</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #166534;
            color: white;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .logout {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }

        .logout:hover {
            background: #b91c1c;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>MyFinance</h2>
        <p>Aplikasi Pengelolaan Keuangan</p>
    </div>

    <div class="container">

        <div class="card">
            <h1>Dashboard</h1>

            <h3>Selamat datang, <?= htmlspecialchars($nama) ?>!</h3>

            <p>Login berhasil.</p>

            <p>Nama pengguna: <?= htmlspecialchars($nama) ?></p>

            <p>Email: <?= htmlspecialchars($email) ?></p>

            <hr>

            <h3>Ringkasan Keuangan</h3>

            <p>Saldo: Rp0</p>
            <p>Total Pemasukan: Rp0</p>
            <p>Total Pengeluaran: Rp0</p>

            <a href="logout.php" class="logout">Logout</a>
        </div>

    </div>

</body>
</html>
