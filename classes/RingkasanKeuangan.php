<?php

class RingkasanKeuangan
{
    private $conn;
    private $userId;

    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
    }

    public function getTotalPemasukan()
    {
        return $this->getTotal("pemasukan");
    }

    public function getTotalPengeluaran()
    {
        return $this->getTotal("pengeluaran");
    }

    private function getTotal($jenis)
    {
        $sql = "SELECT SUM(jumlah) AS total
                FROM transaksi
                WHERE user_id = :user_id AND jenis = :jenis";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $this->userId,
            ':jenis' => $jenis
        ]);

        $hasil = $stmt->fetch(PDO::FETCH_ASSOC);

       return $hasil['total'] !== null ? $hasil['total'] : 0;
    }

    public function getSaldo()
    {
        return $this->getTotalPemasukan() - $this->getTotalPengeluaran();
    }
}
