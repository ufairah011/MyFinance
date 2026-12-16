<?php

require_once __DIR__ . '/Pemasukan.php';
require_once __DIR__ . '/Pengeluaran.php';
require_once __DIR__ . '/RingkasanKeuangan.php';

class KeuanganService
{
    private $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getRingkasan($user_id)
    {
        $query = "SELECT
            SUM(CASE
                WHEN jenis = 'pemasukan' THEN jumlah
                ELSE 0
            END) AS pemasukan,
            SUM(CASE
                WHEN jenis = 'pengeluaran' THEN jumlah
                ELSE 0
            END) AS pengeluaran
            FROM transaksi
            WHERE user_id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return new RingkasanKeuangan(
            $data['pemasukan'] ?? 0,
            $data['pengeluaran'] ?? 0
        );
    }

    public function getTransaksi($user_id)
    {
        $query = "SELECT transaksi.*, kategori.nama_kategori
                  FROM transaksi
                  JOIN kategori
                  ON transaksi.kategori_id = kategori.id
                  WHERE transaksi.user_id = ?
                  ORDER BY transaksi.tanggal DESC, transaksi.id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambahTransaksi(
        $user_id,
        $kategori_id,
        $jumlah,
        $keterangan,
        $tanggal,
        $jenis
    ) {
        if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
            return false;
        }

        if (!is_numeric($jumlah) || (float) $jumlah <= 0) {
            return false;
        }

        $cek = $this->conn->prepare(
            "SELECT id FROM kategori WHERE id = ? AND jenis = ?"
        );

        $cek->execute([$kategori_id, $jenis]);

        if (!$cek->fetch()) {
            return false;
        }

        $query = "INSERT INTO transaksi
                  (user_id, kategori_id, jumlah, keterangan, tanggal, jenis)
                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $user_id,
            $kategori_id,
            $jumlah,
            $keterangan,
            $tanggal,
            $jenis
        ]);
    }
}
