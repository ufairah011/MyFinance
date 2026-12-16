<?php

$judulHalaman = $judulHalaman ?? 'MyFinance';
$halamanAktif = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($judulHalaman) ?> - MyFinance</title>

    <link rel="stylesheet" href="assets/css/style.css?v=4">
</head>
<body>

<div class="app-layout">

    <aside class="sidebar">

        <div class="brand">
            <span class="brand-icon">MF</span>
            <span>MyFinance</span>
        </div>

        <nav class="sidebar-menu">

            <a href="dashboard.php"
                class="<?= $halamanAktif === 'dashboard.php' ? 'active' : '' ?>">
                Dashboard
            </a>

            <a href="tambah.php"
                class="<?= $halamanAktif === 'tambah.php' ? 'active' : '' ?>">
                Tambah Transaksi
            </a>

            <a href="transaksi.php"
                class="<?= $halamanAktif === 'transaksi.php' ? 'active' : '' ?>">
                Riwayat Transaksi
            </a>

            <a href="laporan.php"
                class="<?= $halamanAktif === 'laporan.php' ? 'active' : '' ?>">
                Laporan
            </a>

            <a href="anggaran.php"
                class="<?= $halamanAktif === 'anggaran.php' ? 'active' : '' ?>">
                Anggaran
            </a>

            <a href="tabungan.php"
                class="<?= $halamanAktif === 'tabungan.php' ? 'active' : '' ?>">
                Tabungan
            </a>

            <a href="pengaturan.php"
                class="<?= $halamanAktif === 'pengaturan.php' ? 'active' : '' ?>">
                Pengaturan Akun
            </a>

            <a href="logout.php" class="logout-link">
                Logout
            </a>

        </nav>

    </aside>

    <div class="main-area">

        <header class="topbar">

            <h1><?= e($judulHalaman) ?></h1>

            <div class="user-greeting">
                Halo, <?= e($_SESSION['nama'] ?? 'Pengguna') ?>!
            </div>

        </header>

        <main class="container">
