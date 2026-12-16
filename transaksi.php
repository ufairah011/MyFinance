<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$jenis = $_GET['jenis'] ?? '';
$cari = trim($_GET['cari'] ?? '');
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$pesan = '';

$conditions = ['t.user_id = ?'];
$params = [$user_id];

if (in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
    $conditions[] = 't.jenis = ?';
    $params[] = $jenis;
} else {
    $jenis = '';
}

if ($cari !== '') {
    $conditions[] = '(k.nama_kategori LIKE ? OR t.keterangan LIKE ?)';
    $params[] = "%$cari%";
    $params[] = "%$cari%";
}

if ($dari !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $dari);

    if ($date && $date->format('Y-m-d') === $dari) {
        $conditions[] = 't.tanggal >= ?';
        $params[] = $dari;
    } else {
        $dari = '';
    }
}

if ($sampai !== '') {
    $date = DateTime::createFromFormat('!Y-m-d', $sampai);

    if ($date && $date->format('Y-m-d') === $sampai) {
        $conditions[] = 't.tanggal <= ?';
        $params[] = $sampai;
    } else {
        $sampai = '';
    }
}

$where = implode(' AND ', $conditions);

$stmt = $conn->prepare(
    "SELECT
        t.id,
        t.jenis,
        t.jumlah,
        t.tanggal,
        t.keterangan,
        k.nama_kategori
     FROM transaksi t
     LEFT JOIN kategori k ON t.kategori_id = k.id
     WHERE $where
     ORDER BY t.tanggal DESC, t.id DESC"
);

$stmt->execute($params);
$transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalPemasukan = 0;
$totalPengeluaran = 0;

foreach ($transaksi as $item) {
    if ($item['jenis'] === 'pemasukan') {
        $totalPemasukan += (float) $item['jumlah'];
    } else {
        $totalPengeluaran += (float) $item['jumlah'];
    }
}

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Riwayat Transaksi</h1>
        <p>Kelola dan lihat seluruh transaksi keuanganmu.</p>
    </div>

    <a href="tambah.php" class="primary-link">
        + Tambah Transaksi
    </a>
</div>

<div class="report-summary">
    <div class="report-card">
        <span>Total Pemasukan</span>
        <h2>Rp <?= number_format($totalPemasukan, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Total Pengeluaran</span>
        <h2>Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Jumlah Transaksi</span>
        <h2><?= count($transaksi) ?></h2>
    </div>
</div>

<section class="content-card">
    <div class="card-heading">
        <h2>Daftar Transaksi</h2>
        <p>Gunakan filter untuk menemukan transaksi.</p>
    </div>

    <form method="GET" class="transaction-filter">

        <div class="form-group">
            <label for="cari">Cari transaksi</label>
            <input
                type="text"
                name="cari"
                id="cari"
                value="<?= e($cari) ?>"
                placeholder="Kategori atau keterangan"
            >
        </div>

        <div class="form-group">
            <label for="jenis">Jenis</label>
            <select name="jenis" id="jenis">
                <option value="">Semua</option>
                <option value="pemasukan"
                    <?= $jenis === 'pemasukan' ? 'selected' : '' ?>>
                    Pemasukan
                </option>
                <option value="pengeluaran"
                    <?= $jenis === 'pengeluaran' ? 'selected' : '' ?>>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="dari">Dari tanggal</label>
            <input
                type="date"
                name="dari"
                id="dari"
                value="<?= e($dari) ?>"
            >
        </div>

        <div class="form-group">
            <label for="sampai">Sampai tanggal</label>
            <input
                type="date"
                name="sampai"
                id="sampai"
                value="<?= e($sampai) ?>"
            >
        </div>

        <div class="filter-actions">
            <button type="submit" class="auth-button">
                Filter
            </button>

            <a href="transaksi.php" class="reset-link">
                Reset
            </a>
        </div>

    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($transaksi) > 0): ?>

                    <?php foreach ($transaksi as $data): ?>
                        <tr>
                            <td>
                                <?= date('d/m/Y', strtotime($data['tanggal'])) ?>
                            </td>

                            <td>
                                <?= e(ucfirst($data['jenis'])) ?>
                            </td>

                            <td>
                                <?= e($data['nama_kategori'] ?? '-') ?>
                            </td>

                            <td>
                                <?= e($data['keterangan'] ?? '-') ?>
                            </td>

                            <td>
                                Rp <?= number_format(
                                    $data['jumlah'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                <div class="filter-actions">
                                    <a
                                        href="edit.php?id=<?= e($data['id']) ?>"
                                        class="primary-link"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="hapus.php"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                                    >
                                        <?= csrfField() ?>

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= e($data['id']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="delete-button"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada transaksi yang ditemukan.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
