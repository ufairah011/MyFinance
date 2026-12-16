<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$pesan = '';
$bulan = $_GET['bulan'] ?? date('Y-m');

$bulanValid = DateTime::createFromFormat('!Y-m', $bulan);

if (!$bulanValid || $bulanValid->format('Y-m') !== $bulan) {
    $bulan = date('Y-m');
}

$periode = $bulan . '-01';
$tanggalAwal = $periode;
$tanggalAkhir = date('Y-m-d', strtotime($periode . ' +1 month'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $kategori_id = $_POST['kategori_id'] ?? '';
        $jumlah = $_POST['jumlah'] ?? '';
        $bulanInput = $_POST['bulan'] ?? '';

        $tanggalBulan = DateTime::createFromFormat('!Y-m', $bulanInput);

        if (!filter_var($kategori_id, FILTER_VALIDATE_INT)) {
            $pesan = 'Pilih kategori terlebih dahulu.';
        } elseif (!validAmount($jumlah)) {
            $pesan = 'Jumlah anggaran harus lebih dari 0.';
        } elseif (
            !$tanggalBulan ||
            $tanggalBulan->format('Y-m') !== $bulanInput
        ) {
            $pesan = 'Bulan anggaran tidak valid.';
        } else {
            $cek = $conn->prepare(
                "SELECT id FROM kategori
                 WHERE id = ? AND jenis = 'pengeluaran'"
            );
            $cek->execute([$kategori_id]);

            if (!$cek->fetch()) {
                $pesan = 'Kategori pengeluaran tidak ditemukan.';
            } else {
                $periodeInput = $bulanInput . '-01';

                $cek = $conn->prepare(
                    "SELECT id FROM anggaran
                     WHERE user_id = ?
                       AND kategori_id = ?
                       AND periode = ?"
                );
                $cek->execute([
                    $user_id,
                    $kategori_id,
                    $periodeInput
                ]);

                $anggaranLama = $cek->fetch(PDO::FETCH_ASSOC);

                if ($anggaranLama) {
                    $stmt = $conn->prepare(
                        "UPDATE anggaran
                         SET jumlah = ?
                         WHERE id = ? AND user_id = ?"
                    );
                    $stmt->execute([
                        $jumlah,
                        $anggaranLama['id'],
                        $user_id
                    ]);
                } else {
                    $stmt = $conn->prepare(
                        "INSERT INTO anggaran
                         (user_id, kategori_id, jumlah, periode)
                         VALUES (?, ?, ?, ?)"
                    );
                    $stmt->execute([
                        $user_id,
                        $kategori_id,
                        $jumlah,
                        $periodeInput
                    ]);
                }

                header('Location: anggaran.php?bulan=' . urlencode($bulanInput));
                exit;
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = $_POST['id'] ?? '';

        if (filter_var($id, FILTER_VALIDATE_INT)) {
            $stmt = $conn->prepare(
                "DELETE FROM anggaran
                 WHERE id = ? AND user_id = ?"
            );
            $stmt->execute([$id, $user_id]);
        }

        header('Location: anggaran.php?bulan=' . urlencode($bulan));
        exit;
    }
}

$stmt = $conn->prepare(
    "SELECT id, nama_kategori
     FROM kategori
     WHERE jenis = 'pengeluaran'
     ORDER BY nama_kategori ASC"
);
$stmt->execute();
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare(
    "SELECT
        a.id,
        a.kategori_id,
        a.jumlah,
        a.periode,
        k.nama_kategori,
        COALESCE(SUM(t.jumlah), 0) AS terpakai
     FROM anggaran a
     JOIN kategori k ON a.kategori_id = k.id
     LEFT JOIN transaksi t
        ON t.user_id = a.user_id
        AND t.kategori_id = a.kategori_id
        AND t.jenis = 'pengeluaran'
        AND t.tanggal >= ?
        AND t.tanggal < ?
     WHERE a.user_id = ?
       AND a.periode = ?
     GROUP BY
        a.id,
        a.kategori_id,
        a.jumlah,
        a.periode,
        k.nama_kategori
     ORDER BY k.nama_kategori ASC"
);
$stmt->execute([
    $tanggalAwal,
    $tanggalAkhir,
    $user_id,
    $periode
]);
$dataAnggaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalAnggaran = 0;
$totalTerpakai = 0;

foreach ($dataAnggaran as $item) {
    $totalAnggaran += (float) $item['jumlah'];
    $totalTerpakai += (float) $item['terpakai'];
}

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Anggaran</h1>
        <p>Atur batas pengeluaran berdasarkan kategori.</p>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert alert-error"><?= e($pesan) ?></div>
<?php endif; ?>

<section class="report-summary">
    <div class="report-card">
        <span>Total Anggaran</span>
        <h2>Rp <?= number_format($totalAnggaran, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Total Terpakai</span>
        <h2>Rp <?= number_format($totalTerpakai, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Sisa Anggaran</span>
        <h2>Rp <?= number_format($totalAnggaran - $totalTerpakai, 0, ',', '.') ?></h2>
    </div>
</section>

<section class="content-card">
    <div class="card-heading">
        <h2>Tambah atau Perbarui Anggaran</h2>
        <p>Anggaran dengan kategori dan bulan yang sama akan diperbarui.</p>
    </div>

    <form method="POST">
        <?= csrfField() ?>

        <input type="hidden" name="aksi" value="simpan">

        <div class="form-group">
            <label for="kategori_id">Kategori Pengeluaran</label>
            <select name="kategori_id" id="kategori_id" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($kategori as $item): ?>
                    <option value="<?= e($item['id']) ?>">
                        <?= e($item['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah Anggaran (Rp)</label>
            <input
                type="number"
                name="jumlah"
                id="jumlah"
                min="1"
                step="0.01"
                placeholder="Masukkan batas anggaran"
                required
            >
        </div>

        <div class="form-group">
            <label for="bulan">Bulan Anggaran</label>
            <input
                type="month"
                name="bulan"
                id="bulan"
                value="<?= e($bulan) ?>"
                required
            >
        </div>

        <button type="submit" class="auth-button">
            Simpan Anggaran
        </button>
    </form>
</section>

<section class="content-card">
    <div class="card-heading">
        <h2>Daftar Anggaran</h2>
        <p>Pantau penggunaan anggaran setiap kategori.</p>
    </div>

    <form method="GET" class="budget-month-filter">
        <div class="form-group">
            <label for="filter_bulan">Pilih Bulan</label>
            <input
                type="month"
                name="bulan"
                id="filter_bulan"
                value="<?= e($bulan) ?>"
            >
        </div>

        <button type="submit" class="auth-button">Tampilkan</button>
    </form>

    <?php if (empty($dataAnggaran)): ?>
        <div class="empty-state">
            Belum ada anggaran untuk bulan ini.
        </div>
    <?php else: ?>

        <div class="budget-list">
            <?php foreach ($dataAnggaran as $item): ?>

                <?php
                $batas = (float) $item['jumlah'];
                $terpakai = (float) $item['terpakai'];
                $persentase = $batas > 0
                    ? min(100, ($terpakai / $batas) * 100)
                    : 0;
                $melewati = $terpakai > $batas;
                ?>

                <div class="budget-item">
                    <div class="budget-info">
                        <strong><?= e($item['nama_kategori']) ?></strong>
                        <span>
                            Rp <?= number_format($terpakai, 0, ',', '.') ?>
                            / Rp <?= number_format($batas, 0, ',', '.') ?>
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
                            Pengeluaran melebihi anggaran.
                        </small>
                    <?php else: ?>
                        <small>
                            <?= number_format($persentase, 1, ',', '.') ?>% digunakan.
                        </small>
                    <?php endif; ?>

                    <form method="POST" class="budget-delete-form"
                        onsubmit="return confirm('Hapus anggaran ini?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                        <button type="submit" class="delete-button">
                            Hapus
                        </button>
                    </form>
                </div>

            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
