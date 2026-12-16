<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'] ?? 'Pengguna';
$email = $_SESSION['email'] ?? '';

$query = "SELECT
    SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
    SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
    FROM transaksi
    WHERE user_id = ?";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

$pemasukan = (float) ($data['pemasukan'] ?? 0);
$pengeluaran = (float) ($data['pengeluaran'] ?? 0);
$saldo = $pemasukan - $pengeluaran;

require_once 'includes/header.php';

?>

<div class="card">
    <h1>Dashboard</h1>
    <h3>Selamat datang, <?= e($nama) ?>!</h3>
    <p>Kelola keuangan pribadimu dengan lebih mudah.</p>
    <p>Nama pengguna: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
</div>

<div class="card">
    <h3>Ringkasan Keuangan</h3>

    <p>
        Saldo:
        <strong>Rp<?= number_format($saldo, 0, ',', '.') ?></strong>
    </p>

    <p>
        Total Pemasukan:
        Rp<?= number_format($pemasukan, 0, ',', '.') ?>
    </p>

    <p>
        Total Pengeluaran:
        Rp<?= number_format($pengeluaran, 0, ',', '.') ?>
    </p>
</div>

<div class="card">
    <h3>Menu Keuangan</h3>

    <div class="menu">
        <a href="tambah.php">Tambah Transaksi</a>
        <a href="transaksi.php">Riwayat Transaksi</a>
        <a href="laporan.php">Laporan Keuangan</a>
        <a href="anggaran.php">Anggaran</a>
        <a href="tabungan.php">Tabungan</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
