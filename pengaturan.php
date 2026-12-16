<?php

require_once 'includes/bootstrap.php';
requireLogin();

$pesan = '';
$jenisPesan = '';

$stmt = $conn->prepare(
    "SELECT id, nama, email, password
     FROM users
     WHERE id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'profil') {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nama === '' || $email === '') {
            $pesan = 'Nama dan email wajib diisi.';
            $jenisPesan = 'error';
        } elseif (strlen($nama) > 100) {
            $pesan = 'Nama maksimal 100 karakter.';
            $jenisPesan = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Format email tidak valid.';
            $jenisPesan = 'error';
        } elseif (strlen($email) > 100) {
            $pesan = 'Email maksimal 100 karakter.';
            $jenisPesan = 'error';
        } else {
            $cek = $conn->prepare(
                "SELECT id FROM users WHERE email = ? AND id != ?"
            );
            $cek->execute([$email, $_SESSION['user_id']]);

            if ($cek->fetch()) {
                $pesan = 'Email sudah digunakan akun lain.';
                $jenisPesan = 'error';
            } else {
                $update = $conn->prepare(
                    "UPDATE users SET nama = ?, email = ? WHERE id = ?"
                );
                $update->execute([
                    $nama,
                    $email,
                    $_SESSION['user_id']
                ]);

                $_SESSION['nama'] = $nama;
                $_SESSION['email'] = $email;

                $pesan = 'Profil berhasil diperbarui.';
                $jenisPesan = 'success';
            }
        }
    } elseif ($aksi === 'password') {
        $passwordLama = $_POST['password_lama'] ?? '';
        $passwordBaru = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi'] ?? '';

        if (
            $passwordLama === '' ||
            $passwordBaru === '' ||
            $konfirmasi === ''
        ) {
            $pesan = 'Semua kolom password wajib diisi.';
            $jenisPesan = 'error';
        } elseif (!password_verify($passwordLama, $user['password'])) {
            $pesan = 'Password lama tidak sesuai.';
            $jenisPesan = 'error';
        } elseif (strlen($passwordBaru) < 8) {
            $pesan = 'Password baru minimal 8 karakter.';
            $jenisPesan = 'error';
        } elseif ($passwordBaru !== $konfirmasi) {
            $pesan = 'Konfirmasi password tidak cocok.';
            $jenisPesan = 'error';
        } else {
            $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );
            $update->execute([
                $hash,
                $_SESSION['user_id']
            ]);

            $pesan = 'Password berhasil diganti.';
            $jenisPesan = 'success';

            $stmt = $conn->prepare(
                "SELECT id, nama, email, password
                 FROM users WHERE id = ?"
            );
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } elseif ($aksi === 'hapus_akun') {
        $passwordHapus = $_POST['password_hapus'] ?? '';

        if (!password_verify($passwordHapus, $user['password'])) {
            $pesan = 'Password tidak sesuai. Akun tidak dihapus.';
            $jenisPesan = 'error';
        } else {
            try {
                $conn->beginTransaction();

                foreach (['transaksi', 'anggaran', 'tabungan'] as $tabel) {
                    $hapus = $conn->prepare(
                        "DELETE FROM `$tabel` WHERE user_id = ?"
                    );
                    $hapus->execute([$_SESSION['user_id']]);
                }

                $hapusUser = $conn->prepare(
                    "DELETE FROM users WHERE id = ?"
                );
                $hapusUser->execute([$_SESSION['user_id']]);

                $conn->commit();

                $_SESSION = [];
                session_destroy();

                header('Location: login.php');
                exit;
            } catch (PDOException $e) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }

                $pesan = 'Akun gagal dihapus. Silakan coba lagi.';
                $jenisPesan = 'error';
            }
        }
    }
}

$stmt = $conn->prepare(
    "SELECT id, nama, email, password
     FROM users WHERE id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

require_once 'includes/header.php';

?>

<div class="page-heading">
    <div>
        <h1>Pengaturan Akun</h1>
        <p>Kelola informasi pribadi dan keamanan akunmu.</p>
    </div>
</div>

<?php if ($pesan !== ''): ?>
    <div class="pesan-register <?= e($jenisPesan) ?>">
        <?= e($pesan) ?>
    </div>
<?php endif; ?>

<div class="settings-grid">

    <section class="content-card">
        <div class="card-heading">
            <h2>Informasi Profil</h2>
            <p>Perbarui nama dan email akunmu.</p>
        </div>

        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="aksi" value="profil">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    maxlength="100"
                    value="<?= e($user['nama']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    maxlength="100"
                    value="<?= e($user['email']) ?>"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Simpan Perubahan
            </button>
        </form>
    </section>

    <section class="content-card">
        <div class="card-heading">
            <h2>Keamanan Akun</h2>
            <p>Ganti password untuk menjaga keamanan akun.</p>
        </div>

        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="aksi" value="password">

            <div class="form-group">
                <label>Password Lama</label>
                <input
                    type="password"
                    name="password_lama"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input
                    type="password"
                    name="password_baru"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input
                    type="password"
                    name="konfirmasi"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Ganti Password
            </button>
        </form>
    </section>

    <section class="content-card danger-card">
        <div class="card-heading">
            <h2>Hapus Akun</h2>
            <p>
                Menghapus akun akan menghapus data transaksi,
                anggaran, dan tabungan milik akun tersebut.
                Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus akun dan seluruh datanya?');"
        >
            <?= csrfField() ?>
            <input type="hidden" name="aksi" value="hapus_akun">

            <div class="form-group">
                <label>Masukkan Password untuk Konfirmasi</label>
                <input
                    type="password"
                    name="password_hapus"
                    required
                >
            </div>

            <button type="submit" class="danger-button">
                Hapus Akun Saya
            </button>
        </form>
    </section>

</div>

<?php require_once 'includes/footer.php'; ?>
