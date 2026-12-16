<?php
require_once 'includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'] ?? "Pengguna";
$email = $_SESSION['email'] ?? "";

$query = "SELECT
    SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
    SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
    FROM transaksi
    WHERE user_id = ?";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$pemasukan = $data['pemasukan'] ?? 0;
$pengeluaran = $data['pengeluaran'] ?? 0;
$saldo = $pemasukan - $pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard MyFinance</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
    </div>

    <div class="card">
        <h3>Ringkasan Keuangan</h3>
        <p>Saldo: Rp<?= number_format($saldo, 0, ',', '.') ?></p>
        <p>Total Pemasukan: Rp<?= number_format($pemasukan, 0, ',', '.') ?></p>
        <p>Total Pengeluaran: Rp<?= number_format($pengeluaran, 0, ',', '.') ?></p>
    </div>

    <div class="card">
        <h3>Menu Keuangan</h3>

        <div class="menu">
            <a href="tambah.php">Tambah Transaksi</a>
            <a href="transaksi.php">Riwayat Transaksi</a>
            <a href="laporan.php">Laporan Keuangan</a>
            <a href="anggaran.php">Anggaran</a>
            <a href="tabungan.php">Tabungan</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>

</body>
</html>
