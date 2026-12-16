<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    // Membuat tujuan tabungan
    if (isset($_POST['simpan'])) {

        $nama_tabungan = trim($_POST['nama_tabungan'] ?? '');
        $target = $_POST['target'] ?? '';
        $tanggal_target = $_POST['tanggal_target'] ?? '';

        if ($nama_tabungan === '') {

            $pesan = 'Nama tabungan wajib diisi.';

        } elseif (strlen($nama_tabungan) > 100) {

            $pesan = 'Nama tabungan maksimal 100 karakter.';

        } elseif (!validAmount($target)) {

            $pesan = 'Target tabungan harus lebih dari 0.';

        } else {

            $tanggal = null;

            if ($tanggal_target !== '') {

                $tanggal = DateTime::createFromFormat(
                    'Y-m-d',
                    $tanggal_target
                );

                if (
                    !$tanggal ||
                    $tanggal->format('Y-m-d') !== $tanggal_target
                ) {
                    $pesan = 'Tanggal target tidak valid.';
                } else {
                    $tanggal = $tanggal_target;
                }
            }

            if ($pesan === '') {

                $query = "INSERT INTO tabungan
                          (user_id, nama_tabungan, target, terkumpul, tanggal_target)
                          VALUES (?, ?, ?, 0, ?)";

                $stmt = $conn->prepare($query);

                $stmt->execute([
                    $user_id,
                    $nama_tabungan,
                    $target,
                    $tanggal
                ]);

                header('Location: tabungan.php');
                exit;
            }
        }
    }

    // Menambahkan uang ke tabungan
    elseif (isset($_POST['tambah'])) {

        $id = $_POST['id'] ?? '';
        $nominal = $_POST['nominal'] ?? '';

        if (!filter_var($id, FILTER_VALIDATE_INT)) {

            $pesan = 'Data tabungan tidak valid.';

        } elseif (!validAmount($nominal)) {

            $pesan = 'Nominal yang ditambahkan harus lebih dari 0.';

        } else {

            $query = "UPDATE tabungan
                      SET terkumpul = terkumpul + ?
                      WHERE id = ?
                      AND user_id = ?
                      AND terkumpul + ? <= target";

            $stmt = $conn->prepare($query);

            $stmt->execute([
                $nominal,
                $id,
                $user_id,
                $nominal
            ]);

            if ($stmt->rowCount() > 0) {

                header('Location: tabungan.php');
                exit;

            } else {

                $pesan = 'Tabungan tidak ditemukan atau nominal melebihi sisa target.';
            }
        }
    }
}

// Mengambil tabungan milik pengguna
$query = "SELECT * FROM tabungan
          WHERE user_id = ?
          ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$data_tabungan = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';

?>

<h2>Tabungan Saya</h2>

<p>Kelola tujuan dan perkembangan tabunganmu.</p>

<?php if ($pesan !== ''): ?>

    <p class="pesan-error"><?= e($pesan) ?></p>

<?php endif; ?>

<div class="tabungan-form">

    <h3>Buat Tujuan Tabungan</h3>

    <form method="POST">

        <?= csrfField() ?>

        <div class="form-group">

            <label>Nama Tabungan</label>

            <input
                type="text"
                name="nama_tabungan"
                maxlength="100"
                placeholder="Contoh: Beli Laptop"
                required
            >

        </div>

        <div class="form-group">

            <label>Target Tabungan</label>

            <input
                type="number"
                name="target"
                min="1"
                step="0.01"
                placeholder="Masukkan target tabungan"
                required
            >

        </div>

        <div class="form-group">

            <label>Tanggal Target</label>

            <input type="date" name="tanggal_target">

        </div>

        <button type="submit" name="simpan">
            Simpan Tabungan
        </button>

    </form>

</div>

<h3>Daftar Tabungan</h3>

<?php if (!empty($data_tabungan)): ?>

    <div class="daftar-tabungan">

        <?php foreach ($data_tabungan as $data): ?>

            <?php

            $target = (float) $data['target'];
            $terkumpul = (float) $data['terkumpul'];

            $persentase = $target > 0
                ? min(100, ($terkumpul / $target) * 100)
                : 0;

            ?>

            <div class="tabungan-card">

                <h3><?= e($data['nama_tabungan']) ?></h3>

                <p>
                    Target:
                    <strong>
                        Rp<?= number_format($target, 0, ',', '.') ?>
                    </strong>
                </p>

                <p>
                    Terkumpul:
                    <strong>
                        Rp<?= number_format($terkumpul, 0, ',', '.') ?>
                    </strong>
                </p>

                <p>
                    Tanggal Target:
                    <?= !empty($data['tanggal_target'])
                        ? date('d-m-Y', strtotime($data['tanggal_target']))
                        : '-' ?>
                </p>

                <p>
                    Progres:
                    <?= number_format($persentase, 1) ?>%
                </p>

                <div class="progress-container">

                    <div
                        class="progress-bar"
                        style="width: <?= $persentase ?>%">
                    </div>

                </div>

                <?php if ($terkumpul < $target): ?>

                    <form method="POST" class="tambah-tabungan">

                        <?= csrfField() ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= e($data['id']) ?>"
                        >

                        <div class="form-group">

                            <label>Tambah Uang</label>

                            <input
                                type="number"
                                name="nominal"
                                min="1"
                                step="0.01"
                                placeholder="Masukkan nominal"
                                required
                            >

                        </div>

                        <button type="submit" name="tambah">
                            Tambahkan
                        </button>

                    </form>

                <?php else: ?>

                    <p class="tabungan-selesai">
                        Target tabungan tercapai!
                    </p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

<?php else: ?>

    <p>Belum ada tujuan tabungan. Silakan buat tabungan pertama.</p>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
