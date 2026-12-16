<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$pesan = '';

$jenis = $_POST['jenis'] ?? 'pemasukan';
$kategori_id = $_POST['kategori_id'] ?? '';
$jumlah = $_POST['jumlah'] ?? '';
$tanggal = $_POST['tanggal'] ?? date('Y-m-d');
$keterangan = $_POST['keterangan'] ?? '';

$stmt = $conn->prepare(
    "SELECT id, nama_kategori, jenis
     FROM kategori
     ORDER BY nama_kategori ASC"
);
$stmt->execute();
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $pesan = 'Jenis transaksi tidak valid.';
    } elseif (!filter_var($kategori_id, FILTER_VALIDATE_INT)) {
        $pesan = 'Silakan pilih kategori.';
    } elseif (!validAmount($jumlah)) {
        $pesan = 'Jumlah transaksi harus lebih dari 0.';
    } elseif (strlen($keterangan) > 255) {
        $pesan = 'Keterangan maksimal 255 karakter.';
    } else {
        $tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);

        if (
            !$tanggalValid ||
            $tanggalValid->format('Y-m-d') !== $tanggal
        ) {
            $pesan = 'Tanggal transaksi tidak valid.';
        } else {
            $cek = $conn->prepare(
                "SELECT id FROM kategori
                 WHERE id = ? AND jenis = ?"
            );
            $cek->execute([$kategori_id, $jenis]);

            if (!$cek->fetch()) {
                $pesan = 'Kategori tidak sesuai dengan jenis transaksi.';
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO transaksi
                     (user_id, kategori_id, jumlah, keterangan, tanggal, jenis)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $user_id,
                    $kategori_id,
                    $jumlah,
                    trim($keterangan),
                    $tanggal,
                    $jenis
                ]);

                header('Location: transaksi.php');
                exit;
            }
        }
    }
}

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Tambah Transaksi</h1>
        <p>Catat pemasukan dan pengeluaran keuanganmu.</p>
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
        <p>Isi data transaksi dengan benar.</p>
    </div>

    <form method="POST">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="jenis">Jenis Transaksi</label>
            <select name="jenis" id="jenis" required>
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
            <label for="kategori_id">Kategori</label>
            <select name="kategori_id" id="kategori_id" required>
                <option value="">Pilih Kategori</option>

                <?php foreach ($kategori as $item): ?>
                    <option
                        value="<?= e($item['id']) ?>"
                        data-jenis="<?= e($item['jenis']) ?>"
                        <?= (string) $kategori_id === (string) $item['id'] ? 'selected' : '' ?>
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
                value="<?= e($jumlah) ?>"
                placeholder="Masukkan jumlah transaksi"
                required
            >
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal Transaksi</label>
            <input
                type="date"
                name="tanggal"
                id="tanggal"
                value="<?= e($tanggal) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (Opsional)</label>
            <textarea
                name="keterangan"
                id="keterangan"
                maxlength="255"
                rows="4"
                placeholder="Tambahkan keterangan transaksi"
            ><?= e($keterangan) ?></textarea>
        </div>

        <button type="submit" class="auth-button">
            Simpan Transaksi
        </button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenisSelect = document.getElementById('jenis');
    const kategoriSelect = document.getElementById('kategori_id');

    function filterKategori() {
        const jenisDipilih = jenisSelect.value;
        const pilihan = kategoriSelect.querySelectorAll('option[data-jenis]');

        let pilihanMasihValid = false;

        pilihan.forEach(function (option) {
            const sesuai = option.dataset.jenis === jenisDipilih;

            option.hidden = !sesuai;
            option.disabled = !sesuai;

            if (sesuai && option.selected) {
                pilihanMasihValid = true;
            }
        });

        if (!pilihanMasihValid) {
            kategoriSelect.value = '';
        }
    }

    jenisSelect.addEventListener('change', filterKategori);

    filterKategori();
});
</script>

<?php require_once 'includes/footer.php'; ?>
