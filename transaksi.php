<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$query = "SELECT transaksi.*, kategori.nama_kategori
          FROM transaksi
          JOIN kategori ON transaksi.kategori_id = kategori.id
          WHERE transaksi.user_id = ?
          ORDER BY transaksi.tanggal DESC, transaksi.id DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';

?>

<h2>Riwayat Transaksi</h2>

<a href="tambah.php" class="btn">Tambah Transaksi</a>

<div class="table-responsive">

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

                <td><?= e($item['tanggal']) ?></td>

                <td><?= e(ucfirst($item['jenis'])) ?></td>

                <td><?= e($item['nama_kategori']) ?></td>

                <td>
                    Rp<?= number_format(
                        (float) $item['jumlah'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </td>

                <td><?= e($item['keterangan'] ?? '-') ?></td>

                <td>

                    <form
                        action="hapus.php"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                    >

                        <?= csrfField() ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= e($item['id']) ?>"
                        >

                        <button type="submit" class="logout">
                            Hapus
                        </button>

                    </form>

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
