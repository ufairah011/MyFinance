<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? $_POST['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT)) {
    header('Location: transaksi.php');
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM transaksi
     WHERE id = ? AND user_id = ?"
);
$stmt->execute([$id, $user_id]);

$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    header('Location: transaksi.php');
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $jenis = $_POST['jenis'] ?? '';
    $kategori_id = $_POST['kategori_id'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $tanggal = $_POST['tanggal'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    $tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $pesan = 'Jenis transaksi tidak valid.';
    } elseif (!validAmount($jumlah)) {
        $pesan = 'Jumlah harus lebih dari 0.';
    } elseif (
        !$tanggalValid ||
        $tanggalValid->format('Y-m-d') !== $tanggal
    ) {
        $pesan = 'Tanggal tidak valid.';
    } elseif (strlen($keterangan) > 255) {
        $pesan = 'Keterangan maksimal 255 karakter.';
    } elseif (!filter_var($kategori_id, FILTER_VALIDATE_INT)) {
        $pesan = 'Pilih kategori terlebih dahulu.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id FROM kategori
             WHERE id = ? AND jenis = ?"
        );
        $stmt->execute([$kategori_id, $jenis]);

        if (!$stmt->fetch()) {
            $pesan = 'Kategori tidak sesuai dengan jenis transaksi.';
        } else {
            $stmt = $conn->prepare(
                "UPDATE transaksi
                 SET jenis = ?,
                     kategori_id = ?,
                     jumlah = ?,
                     tanggal = ?,
                     keterangan = ?
                 WHERE id = ? AND user_id = ?"
            );

            $stmt->execute([
                $jenis,
                $kategori_id,
                $jumlah,
                $tanggal,
                $keterangan,
                $id,
                $user_id
            ]);

            header('Location: transaksi.php');
            exit;
        }
    }

    $transaksi['jenis'] = $jenis;
    $transaksi['kategori_id'] = $kategori_id;
    $transaksi['jumlah'] = $jumlah;
    $transaksi['tanggal'] = $tanggal;
    $transaksi['keterangan'] = $keterangan;
}

$stmt = $conn->prepare(
    "SELECT id, nama_kategori
     FROM kategori
     WHERE jenis = ?
     ORDER BY nama_kategori ASC"
);
$stmt->execute($transaksi['jenis']);
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Edit Transaksi</h1>
        <p>Perbarui informasi transaksi keuanganmu.</p>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert alert-error">
        <?= e($pesan) ?>
    </div>
<?php endif; ?>

<section class="content-card">
    <div class="card-heading">
        <h2>Informasi Transaksi</h2>
        <p>Ubah data transaksi sesuai kebutuhan.</p>
    </div>

    <form method="POST">
        <?= csrfField() ?>

        <input type="hidden" name="id" value="<?= e($id) ?>">

        <div class="form-group">
            <label for="jenis">Jenis Transaksi</label>

            <select name="jenis" id="jenis" required>
                <option value="pemasukan"
                    <?= $transaksi['jenis'] === 'pemasukan' ? 'selected' : '' ?>>
                    Pemasukan
                </option>

                <option value="pengeluaran"
                    <?= $transaksi['jenis'] === 'pengeluaran' ? 'selected' : '' ?>>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="kategori_id">Kategori</label>

            <select name="kategori_id" id="kategori_id" required>
                <?php foreach ($kategori as $item): ?>
                    <option
                        value="<?= e($item['id']) ?>"
                        <?= (string) $transaksi['kategori_id'] ===
                            (string) $item['id'] ? 'selected' : '' ?>
                    >
                        <?= e($item['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah (Rp)</label>

            <input
                type="number"
                name="jumlah"
                id="jumlah"
                min="1"
                step="0.01"
                value="<?= e($transaksi['jumlah']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal</label>

            <input
                type="date"
                name="tanggal"
                id="tanggal"
                value="<?= e($transaksi['tanggal']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (Opsional)</label>

            <input
                type="text"
                name="keterangan"
                id="keterangan"
                maxlength="255"
                value="<?= e($transaksi['keterangan'] ?? '') ?>"
                placeholder="Masukkan keterangan"
            >
        </div>

        <button type="submit" class="auth-button">
            Simpan Perubahan
        </button>

        <a href="transaksi.php" class="reset-link">
            Kembali
        </a>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
