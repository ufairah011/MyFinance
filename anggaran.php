<?php
require_once 'includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['simpan'])) {
    $kategori_id = $_POST['kategori_id'];
    $jumlah = $_POST['jumlah'];
    $periode = $_POST['periode'];

    $query = "INSERT INTO anggaran (user_id, kategori_id, jumlah, periode)
              VALUES (:user_id, :kategori_id, :jumlah, :periode)";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':user_id' => $user_id,
        ':kategori_id' => $kategori_id,
        ':jumlah' => $jumlah,
        ':periode' => $periode
    ]);

    header("Location: anggaran.php");
    exit;
}

$query = "SELECT * FROM kategori WHERE jenis = 'pengeluaran'";
$stmt = $conn->prepare($query);
$stmt->execute();
$kategori = $stmt->fetchAll();

$query = "SELECT anggaran.*, kategori.nama_kategori
          FROM anggaran
          JOIN kategori ON anggaran.kategori_id = kategori.id
          WHERE anggaran.user_id = :user_id
          ORDER BY anggaran.periode DESC";

$stmt = $conn->prepare($query);
$stmt->execute([':user_id' => $user_id]);
$data_anggaran = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<h2>Anggaran Bulanan</h2>

<div class="anggaran-form">
    <form action="" method="POST">

        <div class="form-group">
            <label>Kategori Pengeluaran</label>
            <select name="kategori_id" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($kategori as $item): ?>
                    <option value="<?= $item['id']; ?>">
                        <?= htmlspecialchars($item['nama_kategori']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Anggaran</label>
            <input type="number" name="jumlah" min="1" placeholder="Masukkan jumlah anggaran" required>
        </div>

        <div class="form-group">
            <label>Periode</label>
            <input type="date" name="periode" required>
        </div>

        <button type="submit" name="simpan">Simpan Anggaran</button>

    </form>
</div>

<h3>Daftar Anggaran</h3>

<table class="tabel-anggaran">
    <tr>
        <th>Kategori</th>
        <th>Jumlah Anggaran</th>
        <th>Periode</th>
    </tr>

    <?php foreach ($data_anggaran as $data): ?>
        <tr>
            <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
            <td>Rp <?= number_format($data['jumlah'], 0, ',', '.'); ?></td>
            <td><?= date('d-m-Y', strtotime($data['periode'])); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
