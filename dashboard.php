<?php

require_once 'includes/bootstrap.php';

requireLogin();

$judulHalaman = 'Dashboard';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT
        COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END), 0) AS pemasukan,
        COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END), 0) AS pengeluaran,
        COUNT(*) AS jumlah_transaksi
     FROM transaksi
     WHERE user_id = ?"
);
$stmt->execute([$user_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

$pemasukan = (float) $data['pemasukan'];
$pengeluaran = (float) $data['pengeluaran'];
$saldo = $pemasukan - $pengeluaran;

$stmt = $conn->prepare(
    "SELECT
        COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END), 0) AS pemasukan,
        COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END), 0) AS pengeluaran,
        COUNT(*) AS jumlah_transaksi
     FROM transaksi
     WHERE user_id = ?
       AND MONTH(tanggal) = MONTH(CURDATE())
       AND YEAR(tanggal) = YEAR(CURDATE())"
);
$stmt->execute([$user_id]);
$dataBulanIni = $stmt->fetch(PDO::FETCH_ASSOC);

$pemasukanBulanIni = (float) $dataBulanIni['pemasukan'];
$pengeluaranBulanIni = (float) $dataBulanIni['pengeluaran'];
$saldoBulanIni = $pemasukanBulanIni - $pengeluaranBulanIni;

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
     ORDER BY t.tanggal DESC, t.id DESC
     LIMIT 5"
);
$stmt->execute([$user_id]);
$transaksiTerbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare(
    "SELECT
        DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
        SUM(CASE WHEN jenis = 'pemasukan' THEN jumlah ELSE 0 END) AS pemasukan,
        SUM(CASE WHEN jenis = 'pengeluaran' THEN jumlah ELSE 0 END) AS pengeluaran
     FROM transaksi
     WHERE user_id = ?
       AND tanggal >= DATE_FORMAT(
           DATE_SUB(CURDATE(), INTERVAL 5 MONTH),
           '%Y-%m-01'
       )
     GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
     ORDER BY bulan ASC"
);
$stmt->execute([$user_id]);
$dataGrafik = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nilaiMaksimum = 1;

foreach ($dataGrafik as $grafik) {
    $nilaiMaksimum = max(
        $nilaiMaksimum,
        (float) $grafik['pemasukan'],
        (float) $grafik['pengeluaran']
    );
}

$stmt = $conn->prepare(
    "SELECT
        k.nama_kategori,
        SUM(t.jumlah) AS total
     FROM transaksi t
     JOIN kategori k ON t.kategori_id = k.id
     WHERE t.user_id = ?
       AND t.jenis = 'pengeluaran'
       AND MONTH(t.tanggal) = MONTH(CURDATE())
       AND YEAR(t.tanggal) = YEAR(CURDATE())
     GROUP BY k.id, k.nama_kategori
     ORDER BY total DESC
     LIMIT 5"
);
$stmt->execute([$user_id]);
$dataKategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalKategori = array_sum(array_column($dataKategori, 'total'));

$stmt = $conn->prepare(
    "SELECT
        a.id,
        a.jumlah,
        k.nama_kategori,
        COALESCE(SUM(t.jumlah), 0) AS terpakai
     FROM anggaran a
     JOIN kategori k ON a.kategori_id = k.id
     LEFT JOIN transaksi t
        ON t.user_id = a.user_id
        AND t.kategori_id = a.kategori_id
        AND t.jenis = 'pengeluaran'
        AND t.tanggal >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
        AND t.tanggal < DATE_ADD(
            DATE_FORMAT(CURDATE(), '%Y-%m-01'),
            INTERVAL 1 MONTH
        )
     WHERE a.user_id = ?
       AND a.periode = DATE_FORMAT(CURDATE(), '%Y-%m-01')
     GROUP BY a.id, a.jumlah, k.nama_kategori
     ORDER BY k.nama_kategori ASC"
);
$stmt->execute([$user_id]);
$dataAnggaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare(
    "SELECT
        COUNT(*) AS jumlah,
        COALESCE(SUM(target), 0) AS total_target,
        COALESCE(SUM(terkumpul), 0) AS total_terkumpul
     FROM tabungan
     WHERE user_id = ?"
);
$stmt->execute([$user_id]);
$dataTabungan = $stmt->fetch(PDO::FETCH_ASSOC);

$totalTabungan = (float) $dataTabungan['total_terkumpul'];
$totalTargetTabungan = (float) $dataTabungan['total_target'];

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Selamat datang, <?= e($_SESSION['nama'] ?? 'Pengguna') ?>!</h1>
        <p>Berikut ringkasan kondisi keuanganmu.</p>
    </div>

    <a href="tambah.php" class="primary-link">
        + Tambah Transaksi
    </a>
</div>

<section class="summary-grid">

    <div class="summary-card">
        <div class="summary-label">Total Pemasukan</div>
        <div class="summary-value">
            Rp <?= number_format($pemasukan, 0, ',', '.') ?>
        </div>
    </div>

    <div class="summary-card expense">
        <div class="summary-label">Total Pengeluaran</div>
        <div class="summary-value">
            Rp <?= number_format($pengeluaran, 0, ',', '.') ?>
        </div>
    </div>

    <div class="summary-card balance">
        <div class="summary-label">Saldo Saat Ini</div>
        <div class="summary-value">
            Rp <?= number_format($saldo, 0, ',', '.') ?>
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Jumlah Transaksi</div>
        <div class="summary-value">
            <?= number_format((int) $data['jumlah_transaksi'], 0, ',', '.') ?>
        </div>
    </div>

</section>

<section class="report-summary">

    <div class="report-card">
        <span>Pemasukan Bulan Ini</span>
        <h2>
            Rp <?= number_format($pemasukanBulanIni, 0, ',', '.') ?>
        </h2>
    </div>

    <div class="report-card">
        <span>Pengeluaran Bulan Ini</span>
        <h2>
            Rp <?= number_format($pengeluaranBulanIni, 0, ',', '.') ?>
        </h2>
    </div>

    <div class="report-card">
        <span>Saldo Bulan Ini</span>
        <h2>
            Rp <?= number_format($saldoBulanIni, 0, ',', '.') ?>
        </h2>
    </div>

</section>

<section class="dashboard-grid">

    <div class="card">
        <h3>Grafik Keuangan</h3>
        <p>Perbandingan pemasukan dan pengeluaran.</p>

        <?php if (empty($dataGrafik)): ?>

            <div class="empty-state">
                Belum ada data grafik.
            </div>

        <?php else: ?>

            <div class="chart-bars">

                <?php foreach ($dataGrafik as $grafik): ?>

                    <div class="chart-column">

                        <div style="display:flex;align-items:end;gap:4px;height:150px;">

                            <div
                                class="chart-bar"
                                style="height:<?= max(3, (float) $grafik['pemasukan'] / $nilaiMaksimum * 140) ?>px"
                                title="Pemasukan"
                            ></div>

                            <div
                                class="chart-bar expense"
                                style="height:<?= max(3, (float) $grafik['pengeluaran'] / $nilaiMaksimum * 140) ?>px"
                                title="Pengeluaran"
                            ></div>

                        </div>

                        <span class="chart-label">
                            <?= e(date('M Y', strtotime($grafik['bulan'] . '-01'))) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <p style="margin-top:15px;font-size:13px;">
                <span style="color:#A3B18A;">■</span> Pemasukan
                &nbsp;&nbsp;
                <span style="color:#C96C68;">■</span> Pengeluaran
            </p>

        <?php endif; ?>
    </div>

    <div class="card">
        <h3>Pengeluaran Bulan Ini</h3>

        <?php if (empty($dataKategori)): ?>

            <div class="empty-state">
                Belum ada pengeluaran bulan ini.
            </div>

        <?php else: ?>

            <div class="pie-legend">

                <?php foreach ($dataKategori as $kategori): ?>

                    <?php
                    $persentase = $totalKategori > 0
                        ? ((float) $kategori['total'] / $totalKategori) * 100
                        : 0;
                    ?>

                    <div>

                        <div class="legend-item">
                            <span><?= e($kategori['nama_kategori']) ?></span>

                            <strong>
                                <?= number_format($persentase, 1, ',', '.') ?>%
                            </strong>
                        </div>

                        <div class="progress-container">
                            <div
                                class="progress-bar"
                                style="width:<?= $persentase ?>%"
                            ></div>
                        </div>

                        <small>
                            Rp <?= number_format((float) $kategori['total'], 0, ',', '.') ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>
    </div>

</section>

<section class="content-card">

    <div class="card-heading">
        <h3>Pengingat Anggaran</h3>
        <p>Pantau penggunaan anggaran bulan ini.</p>
    </div>

    <?php if (empty($dataAnggaran)): ?>

        <div class="empty-state">
            Belum ada anggaran bulan ini.
            <a href="anggaran.php">Buat anggaran sekarang</a>.
        </div>

    <?php else: ?>

        <div class="budget-list">

            <?php foreach ($dataAnggaran as $anggaran): ?>

                <?php
                $batas = (float) $anggaran['jumlah'];
                $terpakai = (float) $anggaran['terpakai'];

                $persentase = $batas > 0
                    ? min(100, ($terpakai / $batas) * 100)
                    : 0;

                $melewati = $terpakai > $batas;
                ?>

                <div class="budget-item">

                    <div class="budget-info">
                        <strong><?= e($anggaran['nama_kategori']) ?></strong>

                        <span>
                            Rp <?= number_format($terpakai, 0, ',', '.') ?>
                            dari
                            Rp <?= number_format($batas, 0, ',', '.') ?>
                        </span>
                    </div>

                    <div class="progress-track">
                        <div
                            class="<?= $melewati ? 'over-budget-fill' : 'progress-fill' ?>"
                            style="width:<?= $persentase ?>%"
                        ></div>
                    </div>

                    <?php if ($melewati): ?>

                        <small class="budget-warning">
                            Anggaran telah terlampaui.
                        </small>

                    <?php else: ?>

                        <small>
                            <?= number_format($persentase, 1, ',', '.') ?>% digunakan.
                        </small>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <a href="anggaran.php" class="primary-link">
        Kelola Anggaran
    </a>

</section>

<section class="content-card">

    <div class="card-heading">
        <h3>Ringkasan Tabungan</h3>
        <p>Pantau perkembangan target tabunganmu.</p>
    </div>

    <div class="report-summary">

        <div class="report-card">
            <span>Jumlah Tabungan</span>
            <h2><?= (int) $dataTabungan['jumlah'] ?></h2>
        </div>

        <div class="report-card">
            <span>Total Terkumpul</span>
            <h2>
                Rp <?= number_format($totalTabungan, 0, ',', '.') ?>
            </h2>
        </div>

        <div class="report-card">
            <span>Total Target</span>
            <h2>
                Rp <?= number_format($totalTargetTabungan, 0, ',', '.') ?>
            </h2>
        </div>

    </div>

    <a href="tabungan.php" class="primary-link">
        Lihat Tabungan
    </a>

</section>

<section class="content-card">

    <div class="card-heading">
        <h3>Transaksi Terbaru</h3>
        <p>Lima transaksi terakhir yang tercatat.</p>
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

                <?php if (empty($transaksiTerbaru)): ?>

                    <tr>
                        <td colspan="5" class="empty-state">
                            Belum ada transaksi.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($transaksiTerbaru as $item): ?>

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
                                <span class="<?= $item['jenis'] === 'pemasukan' ? 'badge-income' : 'badge-expense' ?>">
                                    <?= e(ucfirst($item['jenis'])) ?>
                                </span>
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

    <a href="transaksi.php" class="primary-link">
        Lihat Semua Transaksi
    </a>

</section>

<?php require_once 'includes/footer.php'; ?>
