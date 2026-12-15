<?php

function formatRupiah($jumlah)
{
    return 'Rp ' . number_format($jumlah, 0, ',', '.');
}

function redirect($halaman)
{
    header("Location: " . $halaman);
    exit;
}

function isLogin()
{
    return isset($_SESSION['user_id']);
}

function harusLogin()
{
    if (!isLogin()) {
        redirect('login.php');
    }
}

function harusLogout()
{
    if (isLogin()) {
        redirect('dashboard.php');
    }
}
