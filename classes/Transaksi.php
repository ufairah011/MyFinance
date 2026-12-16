<?php

abstract class Transaksi implements TransaksiInterface
{
    protected $jumlah;
    protected $keterangan;

    public function __construct($jumlah, $keterangan = '')
    {
        $this->jumlah = (float) $jumlah;
        $this->keterangan = $keterangan;
    }

    public function getJumlah()
    {
        return $this->jumlah;
    }

    public function getKeterangan()
    {
        return $this->keterangan;
    }

    public function hitungTotal()
    {
        return $this->jumlah;
    }
}
