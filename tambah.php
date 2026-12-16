<?php

require_once 'includes/bootstrap.php';

requireLogin();

$pesan = '';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$stmt->execute();
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $jenis = $_POST['jenis'] ?? '';
    $kategori_id = $_POST['kategori_id'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';

    $tanggalValid = DateTime::createFromFormat('Y-m-d', $tanggal);

    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {

        $pesan = 'Jenis transaksi tidak valid.';

    } elseif (!filter_var($kategori_id, FILTER_VALIDATE_INT)) {

        $pesan = 'Kategori harus dipilih.';

    } elseif (!validAmount($jumlah)) {

        $pesan = 'Jumlah transaksi harus lebih dari 0.';

    } elseif (
        !$tanggalValid ||
        $tanggalValid->format('Y-m-d') !== $tanggal
    ) {

        $pesan = 'Tanggal transaksi tidak valid.';

    } else {

        $cek = $conn->prepare(
            "SELECT id FROM kategori WHERE id = ? AND jenis = ?"
        );

        $cek->execute([$kategori_id, $jenis]);

        if ($cek->fetch()) {

            $query = "INSERT INTO transaksi
                (user_id, kategori_id, jumlah, keterangan, tanggal, jenis)
                VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($query);

            $stmt->execute([
                $user_id,
                $kategori_id,
                $jumlah,
                $keterangan,
                $tanggal,
                $jenis
            ]);

            header('Location: transaksi.php');
            exit;

        } else {

            $pesan = 'Kategori tidak sesuai dengan jenis transaksi.';
        }
    }
}

require_once 'includes/header.php';

?>

<h2>Tambah Transaksi</h2>

<?php if ($pesan !== ''): ?>
    <p class="pesan-error"><?= e($pesan) ?></p>
<?php endif; ?>

<form method="POST">

    <?= csrfField() ?>

    <div class="form-group">
        <label>Jenis Transaksi</label>

        <select name="jenis" id="jenis" required>
            <option value="pemasukan">Pemasukan</option>
            <option value="pengeluaran">Pengeluaran</option>
        </select>
    </div>

    <div class="form-group">
        <label>Kategori</label>

        <select name="kategori_id" id="kategori_id" required>
            <option value="">Pilih Kategori</option>

            <?php foreach ($kategori as $item): ?>
                <option
                    value="<?= e($item['id']) ?>"
                    data-jenis="<?= e($item['jenis']) ?>">
                    <?= e($item['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="form-group">
        <label>Jumlah</label>

        <input
            type="number"
            name="jumlah"
            min="1"
            step="0.01"
            placeholder="Masukkan jumlah transaksi"
            required
        >
    </div>

    <div class="form-group">
        <label>Keterangan</label>

        <input
            type="text"
            name="keterangan"
            maxlength="255"
            placeholder="Masukkan keterangan"
        >
    </div>

    <div class="form-group">
        <label>Tanggal</label>

        <input type="date" name="tanggal" required>
    </div>

    <button type="submit">Simpan Transaksi</button>

</form>

<script>
const jenis = document.getElementById('jenis');
const kategori = document.getElementById('kategori_id');

function filterKategori() {

    let tersedia = [];

    Array.from(kategori.options).forEach(option => {

        if (option.value === '') {
            return;
        }

        const cocok = option.dataset.jenis === jenis.value;

        option.hidden = !cocok;
        option.disabled = !cocok;

        if (cocok) {
            tersedia.push(option);
        }
    });

    if (tersedia.length > 0) {
        kategori.value = tersedia[0].value;
    } else {
        kategori.value = '';
    }
}

jenis.addEventListener('change', filterKategori);

filterKategori();
</script>

<?php require_once 'includes/footer.php'; ?>
