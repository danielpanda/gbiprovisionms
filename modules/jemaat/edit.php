<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Sekretaris']);

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$pdo = get_db_connection();
$stmt = $pdo->prepare("SELECT * FROM jemaat WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$jemaat = $stmt->fetch();

if (!$jemaat) {
    set_flash_message('danger', 'Data jemaat tidak ditemukan!');
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik'] ?? '');
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $status_jemaat = trim($_POST['status_jemaat'] ?? 'Aktif');

    if (empty($nik) || empty($nama_lengkap)) {
        $error = 'NIK dan Nama Lengkap wajib diisi!';
    } else {
        try {
            // Cek NIK unik kecuali milik sendiri
            $stmtCek = $pdo->prepare("SELECT id FROM jemaat WHERE nik = ? AND id != ?");
            $stmtCek->execute([$nik, $id]);
            if ($stmtCek->fetch()) {
                $error = 'NIK sudah digunakan oleh jemaat lain!';
            } else {
                $stmtUp = $pdo->prepare("UPDATE jemaat SET nik = ?, nama_lengkap = ?, no_telepon = ?, alamat = ?, status_jemaat = ? WHERE id = ?");
                $stmtUp->execute([$nik, $nama_lengkap, $no_telepon, $alamat, $status_jemaat, $id]);

                set_flash_message('success', 'Data jemaat berhasil diperbarui!');
                header('Location: index.php');
                exit;
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Edit Data Jemaat</h3>
        <p class="text-muted small mb-0">Perbarui informasi data jemaat</p>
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
                    <label class="form-label fw-semibold">NIK</label>
                    <input type="text" name="nik" class="form-control" value="<?= htmlspecialchars($jemaat['nik']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($jemaat['nama_lengkap']) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">No. Telepon / WA</label>
                    <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($jemaat['no_telepon']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status Jemaat</label>
                    <select name="status_jemaat" class="form-select">
                        <option value="Aktif" <?= $jemaat['status_jemaat'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Non-Aktif" <?= $jemaat['status_jemaat'] === 'Non-Aktif' ? 'selected' : '' ?>>Non-Aktif</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Alamat Tempat Tinggal</label>
                <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($jemaat['alamat']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-warning px-4 py-2 fw-semibold"><i class="fa-solid fa-save me-1"></i>Perbarui Data</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
