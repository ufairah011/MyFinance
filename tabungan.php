<?php
require_once 'includes/bootstrap.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$pesan = "";

// Menambahkan tujuan tabungan
if (isset($_POST['simpan'])) {
    $nama_tabungan = trim($_POST['nama_tabungan']);
    $target = $_POST['target'];
    $tanggal_target = !empty($_POST['tanggal_target'])
        ? $_POST['tanggal_target']
        : null;

    if ($nama_tabungan !== "" && is_numeric($target) && $target > 0) {
        $query = "INSERT INTO tabungan
                  (user_id, nama_tabungan, target, terkumpul, tanggal_target)
                  VALUES (:user_id, :nama_tabungan, :target, 0, :tanggal_target)";

        $stmt = $conn->prepare($query);
        $stmt->execute([
            ':user_id' => $user_id,
            ':nama_tabungan' => $nama_tabungan,
            ':target' => $target,
            ':tanggal_target' => $tanggal_target
        ]);

        header("Location: tabungan.php");
        exit;
    } else {
        $pesan = "Nama dan target tabungan harus diisi dengan benar.";
    }
}

// Menambahkan uang ke tabungan
if (isset($_POST['tambah'])) {
    $id = $_POST['id'];
    $nominal = $_POST['nominal'];

    if (is_numeric($nominal) && $nominal > 0) {
        $query = "UPDATE tabungan
                  SET terkumpul = terkumpul + :nominal
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $conn->prepare($query);
        $stmt->execute([
            ':nominal' => $nominal,
            ':id' => $id,
            ':user_id' => $user_id
        ]);

        header("Location: tabungan.php");
        exit;
    } else {
        $pesan = "Nominal yang ditambahkan harus lebih dari 0.";
    }
}

// Mengambil data tabungan pengguna
$query = "SELECT * FROM tabungan
          WHERE user_id = :user_id
          ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->execute([':user_id' => $user_id]);
$data_tabungan = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include 'includes/header.php'; ?>

<h2>Tabungan Saya</h2>

<p>Kelola tujuan dan perkembangan tabunganmu.</p>

<?php if ($pesan !== ""): ?>
    <p class="pesan-error">
        <?= htmlspecialchars($pesan); ?>
    </p>
<?php endif; ?>

<div class="tabungan-form">

    <h3>Buat Tujuan Tabungan</h3>

    <form method="POST">

        <div class="form-group">
            <label>Nama Tabungan</label>
            <input
                type="text"
                name="nama_tabungan"
                placeholder="Contoh: Beli Laptop"
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label>Target Tabungan</label>
            <input
                type="number"
                name="target"
                min="1"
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

<?php if (count($data_tabungan) > 0): ?>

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

                <h3>
                    <?= htmlspecialchars($data['nama_tabungan']); ?>
                </h3>

                <p>
                    Target:
                    <strong>
                        Rp <?= number_format($target, 0, ',', '.'); ?>
                    </strong>
                </p>

                <p>
                    Terkumpul:
                    <strong>
                        Rp <?= number_format($terkumpul, 0, ',', '.'); ?>
                    </strong>
                </p>

                <p>
                    Tanggal Target:
                    <?= $data['tanggal_target']
                        ? date('d-m-Y', strtotime($data['tanggal_target']))
                        : '-'; ?>
                </p>

                <p>
                    Progres:
                    <?= number_format($persentase, 1); ?>%
                </p>

                <div class="progress-container">
                    <div
                        class="progress-bar"
                        style="width: <?= $persentase; ?>%">
                    </div>
                </div>

                <?php if ($terkumpul < $target): ?>

                    <form method="POST" class="tambah-tabungan">

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $data['id']; ?>"
                        >

                        <label>Tambah Uang</label>

                        <input
                            type="number"
                            name="nominal"
                            min="1"
                            placeholder="Masukkan nominal"
                            required
                        >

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

</main>

<?php include 'includes/footer.php'; ?>
