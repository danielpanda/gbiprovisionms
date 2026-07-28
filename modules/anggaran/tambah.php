<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara']);
$current_user = get_current_user_data();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = intval($_POST['tahun'] ?? date('Y'));
    $nama_pos = trim($_POST['nama_pos'] ?? '');
    $jumlah_anggaran = floatval($_POST['jumlah_anggaran'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($tahun < 2000 || empty($nama_pos) || $jumlah_anggaran <= 0) {
        $error = 'Tahun, Nama Pos Anggaran, dan Jumlah Anggaran wajib diisi dengan benar!';
    } else {
        try {
            $pdo = get_db_connection();
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO anggaran (tahun, nama_pos, jumlah_anggaran, keterangan, status_approval, created_by) VALUES (?, ?, ?, ?, 'Pending', ?)");
            $stmt->execute([$tahun, $nama_pos, $jumlah_anggaran, $keterangan, $current_user['id']]);

            // Kirim notifikasi otomatis ke Gembala via tabel inbox
            $pesan = "Bendahara baru saja mengajukan draft pos anggaran: '" . $nama_pos . "' (Tahun " . $tahun . ") sebesar Rp " . number_format($jumlah_anggaran, 0, ',', '.');
            $stmtInbox = $pdo->prepare("INSERT INTO inbox (role_target, judul, pesan, link_referensi, is_read) VALUES ('Gembala', 'Pengajuan Draft Anggaran Baru', ?, 'modules/anggaran/index.php', 0)");
            $stmtInbox->execute([$pesan]);

            $pdo->commit();

            set_flash_message('success', 'Draft pos anggaran berhasil diajukan dan notifikasi telah dikirim ke Gembala!');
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
        <h3 class="fw-bold mb-0">Input Draft Anggaran Tahunan</h3>
        <p class="text-muted small mb-0">Ajukan rencana anggaran baru untuk peninjauan Gembala</p>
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
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tahun Anggaran</label>
                    <input type="number" name="tahun" class="form-control" value="<?= date('Y') ?>" min="2000" max="2100" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Pos / Kategori Anggaran</label>
                    <input type="text" name="nama_pos" class="form-control" placeholder="Contoh: Operasional Gereja / Sie Diakonia / Pemeliharaan Gedung" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Anggaran (Rp)</label>
                <input type="number" step="1000" name="jumlah_anggaran" class="form-control" placeholder="Nominal Rp" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Keterangan / Rincian Singkat</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Tambahkan penjelasan peruntukan atau pertimbangan anggaran ini..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold"><i class="fa-solid fa-paper-plane me-1"></i>Kirim Pengajuan Anggaran</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
