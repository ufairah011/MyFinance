<?php

session_start();

// Hapus semua data session pengguna
$_SESSION = [];

// Hapus session
session_destroy();

// Kembali ke halaman login
header("Location: login.php");
exit;

?>
