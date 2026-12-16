<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $kategori_id = $_POST['kategori_id'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $periode = $_POST['periode'] ?? '';

    $tanggalValid = DateTime::createFromFormat('Y-m-d', $periode);

    if (!filter_var($kategori_id, FILTER_VALIDATE_INT)) {

        $pesan = 'Silakan pilih kategori.';

    } elseif (!validAmount($jumlah)) {

        $pesan = 'Jumlah anggaran harus lebih dari 0.';

    } elseif (
        !$tanggalValid ||
        $tanggalValid->format('Y-m-d') !== $periode
    ) {

        $pesan = 'Periode anggaran tidak valid.';

    } else {

        $cek = $conn->prepare(
            "SELECT id FROM kategori
             WHERE id = ? AND jenis = 'pengeluaran'"
        );

        $cek->execute([$kategori_id]);

        if (!$cek->fetch()) {

            $pesan = 'Kategori yang dipilih bukan kategori pengeluaran.';

        } else {

            $query = "INSERT INTO anggaran
                      (user_id, kategori_id, jumlah, periode)
                      VALUES (?, ?, ?, ?)";

            $stmt = $conn->prepare($query);

            $stmt->execute([
                $user_id,
                $kategori_id,
                $jumlah,
                $periode
            ]);

            header('Location: anggaran.php');
            exit;
        }
    }
}

$stmt = $conn->prepare(
    "SELECT * FROM kategori
     WHERE jenis = 'pengeluaran'
     ORDER BY nama_kategori ASC"
);

$stmt->execute();

$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT anggaran.*, kategori.nama_kategori
          FROM anggaran
          JOIN kategori ON anggaran.kategori_id = kategori.id
          WHERE anggaran.user_id = ?
          ORDER BY anggaran.periode DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$data_anggaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';

?>

<h2>Anggaran Bulanan</h2>

<p>Atur batas pengeluaran berdasarkan kategori.</p>

<?php if ($pesan !== ''): ?>
    <p class="pesan-error"><?= e($pesan) ?></p>
<?php endif; ?>

<div class="anggaran-form">

    <form method="POST">

        <?= csrfField() ?>

        <div class="form-group">

            <label>Kategori Pengeluaran</label>

            <select name="kategori_id" required>

                <option value="">Pilih Kategori</option>

                <?php foreach ($kategori as $item): ?>

                    <option value="<?= e($item['id']) ?>">
                        <?= e($item['nama_kategori']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Jumlah Anggaran</label>

            <input
                type="number"
                name="jumlah"
                min="1"
                step="0.01"
                placeholder="Masukkan jumlah anggaran"
                required
            >

        </div>

        <div class="form-group">

            <label>Periode</label>

            <input type="date" name="periode" required>

        </div>

        <button type="submit">Simpan Anggaran</button>

    </form>

</div>

<h3>Daftar Anggaran</h3>

<div class="table-responsive">

    <table class="tabel-anggaran" border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Kategori</th>
            <th>Jumlah Anggaran</th>
            <th>Periode</th>
        </tr>

        <?php foreach ($data_anggaran as $data): ?>

            <tr>

                <td><?= e($data['nama_kategori']) ?></td>

                <td>
                    Rp<?= number_format(
                        (float) $data['jumlah'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </td>

                <td>
                    <?= date(
                        'd-m-Y',
                        strtotime($data['periode'])
                    ) ?>
                </td>

            </tr>

        <?php endforeach; ?>

        <?php if (empty($data_anggaran)): ?>

            <tr>
                <td colspan="3">Belum ada anggaran.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

<?php require_once 'includes/footer.php'; ?>
