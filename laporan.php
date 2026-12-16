<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];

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

<h2>Laporan Keuangan</h2>

<div class="card">

    <h3>Total Pemasukan</h3>
    <p>Rp<?= number_format($pemasukan, 0, ',', '.') ?></p>

</div>

<div class="card">

    <h3>Total Pengeluaran</h3>
    <p>Rp<?= number_format($pengeluaran, 0, ',', '.') ?></p>

</div>

<div class="card">

    <h3>Saldo Akhir</h3>
    <p>Rp<?= number_format($saldo, 0, ',', '.') ?></p>

</div>

<a href="dashboard.php">Kembali ke Dashboard</a>

<?php require_once 'includes/footer.php'; ?>
