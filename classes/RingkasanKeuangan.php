<?php

class RingkasanKeuangan
{
    private $pemasukan;
    private $pengeluaran;

    public function __construct($pemasukan = 0, $pengeluaran = 0)
    {
        $this->pemasukan = (float) $pemasukan;
        $this->pengeluaran = (float) $pengeluaran;
    }

    public function getPemasukan()
    {
        return $this->pemasukan;
    }

    public function getPengeluaran()
    {
        return $this->pengeluaran;
    }

    public function getSaldo()
    {
        return $this->pemasukan - $this->pengeluaran;
    }
}
