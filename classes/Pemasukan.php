<?php

require_once __DIR__ . '/Transaksi.php';

class Pemasukan extends Transaksi
{
    public function getJenis()
    {
        return 'pemasukan';
    }
}
