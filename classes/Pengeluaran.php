<?php

require_once __DIR__ . '/Transaksi.php';

class Pengeluaran extends Transaksi
{
    public function getJenis()
    {
        return 'pengeluaran';
    }
}
