<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Sekretaris']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik'] ?? '');
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $status_jemaat = trim($_POST['status_jemaat'] ?? 'Aktif');

    $create_account = isset($_POST['create_account']);
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($nik) || empty($nama_lengkap)) {
        $error = 'NIK dan Nama Lengkap wajib diisi!';
    } elseif (strlen($nik) < 10) {
        $error = 'NIK minimal 10 digit!';
    } elseif ($create_account && (empty($username) || empty($password))) {
        $error = 'Username dan Password wajib diisi jika membuat akun login!';
    } else {
        try {
            $pdo = get_db_connection();

            // Cek keunikan NIK
            $stmtCekNik = $pdo->prepare("SELECT id FROM jemaat WHERE nik = ?");
            $stmtCekNik->execute([$nik]);
            if ($stmtCekNik->fetch()) {
                $error = 'NIK sudah terdaftar dalam sistem!';
            } else {
                $user_id = null;
                $pdo->beginTransaction();

                if ($create_account) {
                    $stmtCekUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                    $stmtCekUser->execute([$username]);
                    if ($stmtCekUser->fetch()) {
                        $error = 'Username sudah digunakan oleh user lain!';
                    } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmtInsUser = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'Jemaat')");
                        $stmtInsUser->execute([$username, $hash]);
                        $user_id = $pdo->lastInsertId();
                    }
                }

                if (empty($error)) {
                    $stmtIns = $pdo->prepare("INSERT INTO jemaat (nik, nama_lengkap, no_telepon, alamat, status_jemaat, user_id) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmtIns->execute([$nik, $nama_lengkap, $no_telepon, $alamat, $status_jemaat, $user_id]);

                    $pdo->commit();
                    set_flash_message('success', 'Data Jemaat baru berhasil ditambahkan!');
                    header('Location: index.php');
                    exit;
                } else {
                    $pdo->rollBack();
                }
            }
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Tambah Data Jemaat</h3>
        <p class="text-muted small mb-0">Input data anggota jemaat gereja baru</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" required autofocus>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama lengkap jemaat" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">No. Telepon / WA</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status Jemaat</label>
                    <select name="status_jemaat" class="form-select">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Alamat Tempat Tinggal</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap"></textarea>
            </div>

            <hr class="my-4">

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="create_account" id="createAccountCheck" onchange="document.getElementById('accountFields').style.display = this.checked ? 'block' : 'none';">
                <label class="form-check-label fw-semibold" for="createAccountCheck">
                    Buatkan Akun Login User Jemaat Sekaligus
                </label>
            </div>

            <div id="accountFields" style="display: none;" class="bg-light p-3 rounded mb-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username Login</label>
                        <input type="text" name="username" class="form-control" placeholder="Username">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password login">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold"><i class="fa-solid fa-save me-1"></i>Simpan Data Jemaat</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
