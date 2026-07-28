<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara']);
$current_user = get_current_user_data();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash_message('danger', 'ID Pos Anggaran tidak valid!');
    header('Location: index.php');
    exit;
}

$pdo = get_db_connection();

// Ambil data anggaran
$stmt = $pdo->prepare("SELECT * FROM anggaran WHERE id = ?");
$stmt->execute([$id]);
$anggaran = $stmt->fetch();

if (!$anggaran) {
    set_flash_message('danger', 'Data pos anggaran tidak ditemukan!');
    header('Location: index.php');
    exit;
}

if ($anggaran['status_approval'] === 'Approved') {
    set_flash_message('warning', 'Pos anggaran yang sudah disetujui tidak dapat diubah!');
    header('Location: index.php?tahun=' . $anggaran['tahun']);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = intval($_POST['tahun'] ?? $anggaran['tahun']);
    $nama_pos = trim($_POST['nama_pos'] ?? '');
    $jumlah_anggaran = floatval($_POST['jumlah_anggaran'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($tahun < 2000 || empty($nama_pos) || $jumlah_anggaran <= 0) {
        $error = 'Tahun, Nama Pos Anggaran, dan Jumlah Anggaran wajib diisi dengan benar!';
    } else {
        try {
            $pdo->beginTransaction();

            $is_resubmit = ($anggaran['status_approval'] === 'Rejected');

            // Reset status ke Pending jika sebelumnya Rejected / Diedit
            $stmtUpdate = $pdo->prepare("UPDATE anggaran SET tahun = ?, nama_pos = ?, jumlah_anggaran = ?, keterangan = ?, status_approval = 'Pending', catatan_revisi = NULL, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmtUpdate->execute([$tahun, $nama_pos, $jumlah_anggaran, $keterangan, $id]);

            // Kirim notifikasi otomatis ke Gembala via tabel inbox
            $action_text = $is_resubmit ? "mengirim ulang (resubmit) revisi pos anggaran" : "memperbarui draft pos anggaran";
            $pesan = "Bendahara " . $action_text . ": '" . $nama_pos . "' (Tahun " . $tahun . ") sebesar Rp " . number_format($jumlah_anggaran, 0, ',', '.');
            $stmtInbox = $pdo->prepare("INSERT INTO inbox (role_target, judul, pesan, link_referensi, is_read) VALUES ('Gembala', 'Pembaruan Draft Anggaran', ?, 'modules/anggaran/index.php', 0)");
            $stmtInbox->execute([$pesan]);

            $pdo->commit();

            set_flash_message('success', 'Draft pos anggaran berhasil diperbarui dan dikirim ke Gembala untuk ditinjau!');
            header('Location: index.php?tahun=' . $tahun);
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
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
        <h3 class="fw-bold mb-0">Edit / Resubmit Draft Anggaran</h3>
        <p class="text-muted small mb-0">Perbarui rincian pos anggaran yang berstatus Pending atau Rejected</p>
    </div>
    <a href="index.php?tahun=<?= htmlspecialchars($anggaran['tahun']) ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <?php if (!empty($anggaran['catatan_revisi'])): ?>
            <div class="alert alert-warning mb-4" role="alert">
                <h6 class="alert-heading fw-bold"><i class="fa-solid fa-triangle-exclamation me-1"></i>Catatan Revisi dari Gembala:</h6>
                <p class="mb-0 small"><?= nl2br(htmlspecialchars($anggaran['catatan_revisi'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tahun Anggaran</label>
                    <input type="number" name="tahun" class="form-control" value="<?= htmlspecialchars($anggaran['tahun']) ?>" min="2000" max="2100" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Pos / Kategori Anggaran</label>
                    <input type="text" name="nama_pos" class="form-control" value="<?= htmlspecialchars($anggaran['nama_pos']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Anggaran (Rp)</label>
                <input type="number" step="1000" name="jumlah_anggaran" class="form-control" value="<?= htmlspecialchars($anggaran['jumlah_anggaran']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Keterangan / Rincian Singkat</label>
                <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($anggaran['keterangan']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold"><i class="fa-solid fa-rotate me-1"></i>Simpan & Resubmit Anggaran</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
