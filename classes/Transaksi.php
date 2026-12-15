<?php

require_once __DIR__ . '/TransaksiInterface.php';

abstract class Transaksi implements TransaksiInterface
{
    protected $id;
    protected $userId;
    protected $kategoriId;
    protected $jumlah;
    protected $keterangan;
    protected $tanggal;

    public function __construct($userId, $kategoriId, $jumlah, $keterangan, $tanggal)
    {
        $this->userId = $userId;
        $this->kategoriId = $kategoriId;
        $this->jumlah = $jumlah;
        $this->keterangan = $keterangan;
        $this->tanggal = $tanggal;
    }

    public function getJumlah()
    {
        return $this->jumlah;
    }

    public function getTanggal()
    {
        return $this->tanggal;
    }

    abstract public function getJenis();
}
