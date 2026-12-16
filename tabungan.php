<?php

require_once 'includes/bootstrap.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {
        $nama = trim($_POST['nama_tabungan'] ?? '');
        $target = $_POST['target'] ?? '';
        $tanggal_target = $_POST['tanggal_target'] ?? '';

        if ($nama === '' || strlen($nama) > 100) {
            $pesan = 'Nama tabungan wajib diisi maksimal 100 karakter.';
        } elseif (!validAmount($target)) {
            $pesan = 'Target tabungan harus lebih dari 0.';
        } else {
            $tanggalValid = null;

            if ($tanggal_target !== '') {
                $tanggalValid = DateTime::createFromFormat(
                    '!Y-m-d',
                    $tanggal_target
                );

                if (
                    !$tanggalValid ||
                    $tanggalValid->format('Y-m-d') !== $tanggal_target
                ) {
                    $pesan = 'Tanggal target tidak valid.';
                }
            }

            if ($pesan === '') {
                $stmt = $conn->prepare(
                    "INSERT INTO tabungan
                     (user_id, nama_tabungan, target, terkumpul, tanggal_target)
                     VALUES (?, ?, ?, 0, ?)"
                );

                $stmt->execute([
                    $user_id,
                    $nama,
                    $target,
                    $tanggal_target !== '' ? $tanggal_target : null
                ]);

                header('Location: tabungan.php');
                exit;
            }
        }
    } elseif ($aksi === 'tambah') {
        $id = $_POST['id'] ?? '';
        $nominal = $_POST['nominal'] ?? '';

        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $pesan = 'Target tabungan tidak valid.';
        } elseif (!validAmount($nominal)) {
            $pesan = 'Jumlah tambahan harus lebih dari 0.';
        } else {
            $stmt = $conn->prepare(
                "UPDATE tabungan
                 SET terkumpul = terkumpul + ?
                 WHERE id = ?
                   AND user_id = ?
                   AND terkumpul + ? <= target"
            );

            $stmt->execute([
                $nominal,
                $id,
                $user_id,
                $nominal
            ]);

            if ($stmt->rowCount() === 0) {
                $cek = $conn->prepare(
                    "SELECT id FROM tabungan
                     WHERE id = ? AND user_id = ?"
                );
                $cek->execute([$id, $user_id]);

                if (!$cek->fetch()) {
                    $pesan = 'Target tabungan tidak ditemukan.';
                } else {
                    $pesan = 'Jumlah tambahan melebihi sisa target tabungan.';
                }
            } else {
                header('Location: tabungan.php');
                exit;
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = $_POST['id'] ?? '';

        if (filter_var($id, FILTER_VALIDATE_INT)) {
            $stmt = $conn->prepare(
                "DELETE FROM tabungan
                 WHERE id = ? AND user_id = ?"
            );
            $stmt->execute([$id, $user_id]);
        }

        header('Location: tabungan.php');
        exit;
    }
}

$stmt = $conn->prepare(
    "SELECT
        id,
        nama_tabungan,
        target,
        terkumpul,
        tanggal_target
     FROM tabungan
     WHERE user_id = ?
     ORDER BY created_at DESC, id DESC"
);
$stmt->execute([$user_id]);
$dataTabungan = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalTarget = 0;
$totalTerkumpul = 0;

foreach ($dataTabungan as $item) {
    $totalTarget += (float) $item['target'];
    $totalTerkumpul += (float) $item['terkumpul'];
}

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Tabungan</h1>
        <p>Rencanakan dan pantau target tabunganmu.</p>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="alert alert-error">
        <?= e($pesan) ?>
    </div>
<?php endif; ?>

<section class="report-summary">
    <div class="report-card">
        <span>Total Target</span>
        <h2>Rp <?= number_format($totalTarget, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Total Terkumpul</span>
        <h2>Rp <?= number_format($totalTerkumpul, 0, ',', '.') ?></h2>
    </div>

    <div class="report-card">
        <span>Sisa Target</span>
        <h2>Rp <?= number_format(max(0, $totalTarget - $totalTerkumpul), 0, ',', '.') ?></h2>
    </div>
</section>

<section class="content-card">
    <div class="card-heading">
        <h2>Buat Target Tabungan</h2>
        <p>Tentukan tujuan dan jumlah uang yang ingin dikumpulkan.</p>
    </div>

    <form method="POST">
        <?= csrfField() ?>

        <input type="hidden" name="aksi" value="simpan">

        <div class="form-group">
            <label for="nama_tabungan">Nama Tabungan</label>
            <input
                type="text"
                name="nama_tabungan"
                id="nama_tabungan"
                maxlength="100"
                placeholder="Contoh: Laptop"
                required
            >
        </div>

        <div class="form-group">
            <label for="target">Target Tabungan (Rp)</label>
            <input
                type="number"
                name="target"
                id="target"
                min="1"
                step="0.01"
                placeholder="Masukkan target"
                required
            >
        </div>

        <div class="form-group">
            <label for="tanggal_target">Tanggal Target (Opsional)</label>
            <input
                type="date"
                name="tanggal_target"
                id="tanggal_target"
            >
        </div>

        <button type="submit" class="auth-button">
            Buat Target Tabungan
        </button>
    </form>
</section>

<section class="content-card">
    <div class="card-heading">
        <h2>Daftar Tabungan</h2>
        <p>Perkembangan seluruh target tabunganmu.</p>
    </div>

    <?php if (empty($dataTabungan)): ?>

        <div class="empty-state">
            Belum ada target tabungan. Buat target pertamamu.
        </div>

    <?php else: ?>

        <div class="savings-grid">

            <?php foreach ($dataTabungan as $item): ?>

                <?php
                $target = (float) $item['target'];
                $terkumpul = (float) $item['terkumpul'];

                $persentase = $target > 0
                    ? min(100, ($terkumpul / $target) * 100)
                    : 0;

                $selesai = $terkumpul >= $target;
                ?>

                <div class="savings-card">

                    <div class="savings-icon">
                        <span>♧</span>
                    </div>

                    <h3><?= e($item['nama_tabungan']) ?></h3>

                    <div class="savings-amount">
                        Rp <?= number_format($terkumpul, 0, ',', '.') ?>
                    </div>

                    <div class="savings-target">
                        Target: Rp <?= number_format($target, 0, ',', '.') ?>
                    </div>

                    <div class="progress-track">
                        <div
                            class="progress-fill"
                            style="width:<?= $persentase ?>%"
                        ></div>
                    </div>

                    <div class="savings-progress-info">
                        <?= number_format($persentase, 1, ',', '.') ?>% tercapai
                    </div>

                    <?php if ($item['tanggal_target']): ?>
                        <p>
                            Target tanggal:
                            <?= e(date('d/m/Y', strtotime($item['tanggal_target']))) ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($selesai): ?>

                        <div class="savings-complete">
                            Target tabungan tercapai!
                        </div>

                    <?php else: ?>

                        <form method="POST" class="savings-deposit-form">
                            <?= csrfField() ?>

                            <input type="hidden" name="aksi" value="tambah">
                            <input type="hidden" name="id" value="<?= e($item['id']) ?>">

                            <div class="form-group">
                                <label>Tambah Tabungan (Rp)</label>
                                <input
                                    type="number"
                                    name="nominal"
                                    min="1"
                                    max="<?= e($target - $terkumpul) ?>"
                                    step="0.01"
                                    placeholder="Jumlah tambahan"
                                    required
                                >
                            </div>

                            <button type="submit" class="auth-button">
                                Tambah Uang
                            </button>
                        </form>

                    <?php endif; ?>

                    <form
                        method="POST"
                        class="savings-delete-form"
                        onsubmit="return confirm('Yakin ingin menghapus target tabungan ini?')"
                    >
                        <?= csrfField() ?>

                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= e($item['id']) ?>">

                        <button type="submit" class="delete-button">
                            Hapus Target
                        </button>
                    </form>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
