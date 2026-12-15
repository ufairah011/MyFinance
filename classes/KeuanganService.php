<?php

require_once __DIR__ . '/Pemasukan.php';
require_once __DIR__ . '/Pengeluaran.php';
require_once __DIR__ . '/RingkasanKeuangan.php';

class KeuanganService
{
    private $conn;
    private $userId;

    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
    }

    public function tambahPemasukan($kategoriId, $jumlah, $keterangan, $tanggal)
    {
        $pemasukan = new Pemasukan(
            $this->conn,
            $this->userId,
            $kategoriId,
            $jumlah,
            $keterangan,
            $tanggal
        );

        return $pemasukan->tambahTransaksi();
    }

    public function tambahPengeluaran($kategoriId, $jumlah, $keterangan, $tanggal)
    {
        $pengeluaran = new Pengeluaran(
            $this->conn,
            $this->userId,
            $kategoriId,
            $jumlah,
            $keterangan,
            $tanggal
        );

        return $pengeluaran->tambahTransaksi();
    }

    public function getRingkasan()
    {
        $ringkasan = new RingkasanKeuangan($this->conn, $this->userId);

        return [
            'pemasukan' => $ringkasan->getTotalPemasukan(),
            'pengeluaran' => $ringkasan->getTotalPengeluaran(),
            'saldo' => $ringkasan->getSaldo()
        ];
    }
}
