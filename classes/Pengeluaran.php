<?php

require_once __DIR__ . '/Transaksi.php';

class Pengeluaran extends Transaksi
{
    private $conn;

    public function __construct($conn, $userId, $kategoriId, $jumlah, $keterangan, $tanggal)
    {
        parent::__construct($userId, $kategoriId, $jumlah, $keterangan, $tanggal);
        $this->conn = $conn;
    }

    public function tambahTransaksi()
    {
        $sql = "INSERT INTO transaksi
                (user_id, kategori_id, jumlah, keterangan, tanggal, jenis)
                VALUES
                (:user_id, :kategori_id, :jumlah, :keterangan, :tanggal, :jenis)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $this->userId,
            ':kategori_id' => $this->kategoriId,
            ':jumlah' => $this->jumlah,
            ':keterangan' => $this->keterangan,
            ':tanggal' => $this->tanggal,
            ':jenis' => $this->getJenis()
        ]);
    }

    public function getTransaksi()
    {
        $sql = "SELECT * FROM transaksi
                WHERE user_id = :user_id AND jenis = :jenis
                ORDER BY tanggal DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $this->userId,
            ':jenis' => $this->getJenis()
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getJenis()
    {
        return "pengeluaran";
    }
}
