<?php
require_once 'includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

$stmt = $conn->prepare("SELECT * FROM kategori");
$stmt->execute();
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $_SESSION['user_id'];
    $kategori_id = $_POST['kategori_id'];
    $jumlah = $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];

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

        header("Location: transaksi.php");
        exit;

    } else {
        $pesan = "Kategori tidak sesuai dengan jenis transaksi!";
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="container">

    <h2>Tambah Transaksi</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Jenis Transaksi</label>
        <select name="jenis" id="jenis" required>
            <option value="pemasukan">Pemasukan</option>
            <option value="pengeluaran">Pengeluaran</option>
        </select>

        <br><br>

        <label>Kategori</label>
        <select name="kategori_id" id="kategori_id" required>
            <?php foreach ($kategori as $item): ?>
                <option
                    value="<?= $item['id'] ?>"
                    data-jenis="<?= $item['jenis'] ?>">
                    <?= htmlspecialchars($item['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Jumlah</label>
        <input type="number" name="jumlah" min="1" step="0.01" required>

        <br><br>

        <label>Keterangan</label>
        <input type="text" name="keterangan">

        <br><br>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <br><br>

        <button type="submit">Simpan Transaksi</button>

    </form>

</div>

<script>
const jenis = document.getElementById('jenis');
const kategori = document.getElementById('kategori_id');

function filterKategori() {
    let tersedia = [];

    Array.from(kategori.options).forEach(option => {
        option.hidden = option.dataset.jenis !== jenis.value;
        option.disabled = option.hidden;

        if (!option.hidden) {
            tersedia.push(option);
        }
    });

    if (tersedia.length > 0) {
        kategori.value = tersedia[0].value;
    }
}

jenis.addEventListener('change', filterKategori);
filterKategori();
</script>

<?php require_once 'includes/footer.php'; ?>
