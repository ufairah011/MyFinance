<?php
require_once 'includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$query = "SELECT transaksi.*, kategori.nama_kategori
          FROM transaksi
          JOIN kategori ON transaksi.kategori_id = kategori.id
          WHERE transaksi.user_id = ?
          ORDER BY transaksi.tanggal DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once 'includes/header.php'; ?>

<div class="container">
    <h2>Riwayat Transaksi</h2>

    <a href="tambah.php">Tambah Transaksi</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['tanggal']) ?></td>
            <td><?= htmlspecialchars($item['jenis']) ?></td>
            <td><?= htmlspecialchars($item['nama_kategori']) ?></td>
            <td>Rp<?= number_format($item['jumlah'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($item['keterangan'] ?? '') ?></td>
            <td>
                <a href="hapus.php?id=<?= $item['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($data)): ?>
        <tr>
            <td colspan="6">Belum ada transaksi.</td>
        </tr>
        <?php endif; ?>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
