<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$pesan = '';

$validDari = DateTime::createFromFormat('!Y-m-d', $dari);
$validSampai = DateTime::createFromFormat('!Y-m-d', $sampai);

if (
    !$validDari ||
    $validDari->format('Y-m-d') !== $dari ||
    !$validSampai ||
    $validSampai->format('Y-m-d') !== $sampai
) {
    $pesan = 'Tanggal laporan tidak valid.';
    $dari = date('Y-m-01');
    $sampai = date('Y-m-d');
} elseif ($dari > $sampai) {
    $pesan = 'Tanggal awal tidak boleh melebihi tanggal akhir.';
    $dari = date('Y-m-01');
    $sampai = date('Y-m-d');
}

$stmt = $conn->prepare(
    "SELECT
        COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END), 0) AS pemasukan,
        COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END), 0) AS pengeluaran,
        COUNT(*) AS jumlah_transaksi
     FROM transaksi
     WHERE user_id = ?
       AND tanggal BETWEEN ? AND ?"
);
$stmt->execute([$user_id, $dari, $sampai]);
$ringkasan = $stmt->fetch(PDO::FETCH_ASSOC);

$pemasukan = (float) $ringkasan['pemasukan'];
$pengeluaran = (float) $ringkasan['pengeluaran'];
$saldo = $pemasukan - $pengeluaran;

$stmt = $conn->prepare(
    "SELECT
        k.nama_kategori,
        SUM(t.jumlah) AS total
     FROM transaksi t
     JOIN kategori k ON t.kategori_id = k.id
     WHERE t.user_id = ?
       AND t.jenis = 'pengeluaran'
       AND t.tanggal BETWEEN ? AND ?
     GROUP BY k.id, k.nama_kategori
     ORDER BY total DESC"
);
$stmt->execute([$user_id, $dari, $sampai]);
$dataKategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
     WHERE t.user_id = ?
       AND t.tanggal BETWEEN ? AND ?
     ORDER BY t.tanggal DESC, t.id DESC"
);
$stmt->execute([$user_id, $dari, $sampai]);
$dataTransaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalKategori = array_sum(array_column($dataKategori, 'total'));

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Laporan Keuangan</h1>
        <p>Lihat ringkasan pemasukan dan pengeluaranmu.</p>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert alert-error">
        <?= e($pesan) ?>
    </div>
<?php endif; ?>

<section class="content-card">

    <div class="card-heading">
        <h2>Filter Periode Laporan</h2>
        <p>Pilih tanggal awal dan akhir laporan.</p>
    </div>

    <form method="GET" class="filter-form">

        <div class="form-group">
            <label for="dari">Dari Tanggal</label>
            <input
                type="date"
                name="dari"
                id="dari"
                value="<?= e($dari) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="sampai">Sampai Tanggal</label>
            <input
                type="date"
                name="sampai"
                id="sampai"
                value="<?= e($sampai) ?>"
                required
            >
        </div>

        <div class="filter-actions">
            <button type="submit" class="auth-button">
                Tampilkan Laporan
            </button>

            <a href="laporan.php" class="reset-link">
                Reset
            </a>
        </div>

    </form>

</section>

<section class="report-summary">

    <div class="report-card">
        <span>Total Pemasukan</span>
        <h2>Rp <?= number_format($pemasukan, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Total Pengeluaran</span>
        <h2>Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Selisih Keuangan</span>
        <h2>Rp <?= number_format($saldo, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Jumlah Transaksi</span>
        <h2><?= (int) $ringkasan['jumlah_transaksi'] ?></h2>
    </div>

</section>

<section class="content-card">

    <div class="card-heading">
        <h2>Pengeluaran Berdasarkan Kategori</h2>
        <p>Rincian penggunaan uang pada periode terpilih.</p>
    </div>

    <?php if (empty($dataKategori)): ?>

        <div class="empty-state">
            Belum ada data pengeluaran pada periode ini.
        </div>

    <?php else: ?>

        <div class="category-report">

            <?php foreach ($dataKategori as $item): ?>

                <?php
                $persentase = $totalKategori > 0
                    ? ((float) $item['total'] / $totalKategori) * 100
                    : 0;
                ?>

                <div class="category-report-info">

                    <div class="legend-item">
                        <strong><?= e($item['nama_kategori']) ?></strong>

                        <span>
                            Rp <?= number_format((float) $item['total'], 0, ',', '.') ?>
                        </span>
                    </div>

                    <div class="progress-track">
                        <div
                            class="progress-fill"
                            style="width:<?= $persentase ?>%"
                        ></div>
                    </div>

                    <small>
                        <?= number_format($persentase, 1, ',', '.') ?>%
                    </small>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<section class="content-card">

    <div class="card-heading">
        <h2>Detail Transaksi</h2>
        <p>Seluruh transaksi dalam periode yang dipilih.</p>
    </div>

    <div class="table-responsive">

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($dataTransaksi)): ?>

                    <tr>
                        <td colspan="5" class="empty-state">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($dataTransaksi as $item): ?>

                        <tr>

                            <td>
                                <?= e(date('d/m/Y', strtotime($item['tanggal']))) ?>
                            </td>

                            <td>
                                <?= e($item['nama_kategori'] ?? '-') ?>
                            </td>

                            <td>
                                <?= e($item['keterangan'] ?? '-') ?>
                            </td>

                            <td>
                                <?= e(ucfirst($item['jenis'])) ?>
                            </td>

                            <td>
                                Rp <?= number_format((float) $item['jumlah'], 0, ',', '.') ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>
