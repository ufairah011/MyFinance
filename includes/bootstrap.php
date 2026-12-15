<?php

session_start();

require_once __DIR__ . '/../config/Database.php';

require_once __DIR__ . '/../classes/TransaksiInterface.php';
require_once __DIR__ . '/../classes/Transaksi.php';
require_once __DIR__ . '/../classes/Pemasukan.php';
require_once __DIR__ . '/../classes/Pengeluaran.php';
require_once __DIR__ . '/../classes/RingkasanKeuangan.php';
require_once __DIR__ . '/../classes/KeuanganService.php';

$database = new Database();
$conn = $database->connect();
