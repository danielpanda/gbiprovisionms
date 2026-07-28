<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Sekretaris']);
$current_user = get_current_user_data();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul_kegiatan = trim($_POST['judul_kegiatan'] ?? '');
    $tanggal_pelaksanaan = trim($_POST['tanggal_pelaksanaan'] ?? '');
    $estimasi_biaya = floatval($_POST['estimasi_biaya'] ?? 0);

    if (empty($judul_kegiatan) || empty($tanggal_pelaksanaan) || $estimasi_biaya <= 0) {
        $error = 'Judul Kegiatan, Tanggal Pelaksanaan, dan Estimasi Biaya wajib diisi!';
    } else {
        $file_name = null;
        if (isset($_FILES['file_proposal']) && $_FILES['file_proposal']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['file_proposal']['tmp_name'];
            $orig_name = $_FILES['file_proposal']['name'];
            $file_size = $_FILES['file_proposal']['size'];
            $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

            $allowed_exts = ['pdf', 'doc', 'docx'];
            if (!in_array($ext, $allowed_exts)) {
                $error = 'Format berkas hanya diperbolehkan PDF, DOC, atau DOCX!';
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB
                $error = 'Ukuran berkas maksimal 5MB!';
            } else {
                $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $orig_name);
                $upload_dir = __DIR__ . '/../../uploads/proposals/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                if (!move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
                    $error = 'Gagal mengunggah berkas proposal!';
                }
            }
        }

        if (empty($error)) {
            try {
                $pdo = get_db_connection();
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO proposal_kegiatan (judul_kegiatan, tanggal_pelaksanaan, estimasi_biaya, file_proposal, status, created_by) VALUES (?, ?, ?, ?, 'Submitted', ?)");
                $stmt->execute([$judul_kegiatan, $tanggal_pelaksanaan, $estimasi_biaya, $file_name, $current_user['id']]);

                // Kirim notifikasi ke Bendahara via tabel inbox
                $pesan = "Sekretaris baru saja mengunggah proposal kegiatan: '" . $judul_kegiatan . "' dengan estimasi biaya Rp " . number_format($estimasi_biaya, 0, ',', '.');
                $stmtInbox = $pdo->prepare("INSERT INTO inbox (role_target, judul, pesan, link_referensi, is_read) VALUES ('Bendahara', 'Proposal Kegiatan Baru', ?, 'modules/proposal/index.php', 0)");
                $stmtInbox->execute([$pesan]);

                $pdo->commit();

                set_flash_message('success', 'Proposal kegiatan berhasil diajukan dan notifikasi telah dikirim ke Bendahara!');
                header('Location: index.php');
                exit;
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
            }
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Ajukan Proposal Kegiatan</h3>
        <p class="text-muted small mb-0">Input rincian proposal & unggah berkas administrasi</p>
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

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Kegiatan</label>
                <input type="text" name="judul_kegiatan" class="form-control" placeholder="Contoh: Panitia Natal 2026 / Bakti Sosial Jemaat" required autofocus>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_pelaksanaan" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Estimasi Biaya (Rp)</label>
                    <input type="number" step="1000" name="estimasi_biaya" class="form-control" placeholder="Nominal Rp" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Upload Berkas Proposal (PDF / DOC / DOCX, Maks 5MB)</label>
                <input type="file" name="file_proposal" class="form-control" accept=".pdf,.doc,.docx">
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold"><i class="fa-solid fa-paper-plane me-1"></i>Kirim Pengajuan Proposal</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
