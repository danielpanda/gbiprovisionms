<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();
$role = $user['role'];
$pdo = get_db_connection();

// Status Filter
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

$where = "WHERE 1=1";
$params = [];

if ($role === 'Jemaat') {
    // Cari jemaat_id milik user ini
    $stmtJ = $pdo->prepare("SELECT id FROM jemaat WHERE user_id = :uid LIMIT 1");
    $stmtJ->execute(['uid' => $user['id']]);
    $jemaat = $stmtJ->fetch();
    if ($jemaat) {
        $where .= " AND f.jemaat_id = :jemaat_id";
        $params['jemaat_id'] = $jemaat['id'];
    }
}

if (!empty($filter_status)) {
    $where .= " AND f.status_tanggapan = :status";
    $params['status'] = $filter_status;
}

$stmtFb = $pdo->prepare("
    SELECT 
        f.*,
        j.nama_lengkap AS nama_jemaat,
        j.nik,
        u_resp.username AS responder_username,
        u_resp.role AS responder_role
    FROM feedback f
    LEFT JOIN jemaat j ON f.jemaat_id = j.id
    LEFT JOIN users u_resp ON f.responded_by = u_resp.id
    $where
    ORDER BY f.tanggal DESC
");
$stmtFb->execute($params);
$feedbackList = $stmtFb->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-comments text-primary me-2"></i>Feedback Pelayanan Keuangan</h3>
        <p class="text-muted small mb-0">Daftar Masukan, Saran, & Tanggapan Internal Pengurus Keuangan Gereja</p>
    </div>
    <div>
        <a href="kirim.php" class="btn btn-primary btn-sm fw-semibold">
            <i class="fa-solid fa-plus me-1"></i>Buat Feedback Baru
        </a>
    </div>
</div>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($_SESSION['flash_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>

<!-- Filter Card -->
<div class="card border-0 shadow-sm p-3 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-sm <?= empty($filter_status) ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua Status</a>
            <a href="index.php?status=Pending" class="btn btn-sm <?= $filter_status === 'Pending' ? 'btn-warning' : 'btn-outline-warning' ?>">Pending</a>
            <a href="index.php?status=Responded" class="btn btn-sm <?= $filter_status === 'Responded' ? 'btn-success' : 'btn-outline-success' ?>">Responded</a>
        </div>
        <span class="text-muted small">Total: <strong><?= count($feedbackList) ?></strong> Item</span>
    </div>
</div>

<!-- List Feedback -->
<div class="row g-3">
    <?php if (empty($feedbackList)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm p-5 text-center text-muted">
                <i class="fa-solid fa-comment-slash fa-3x mb-3 text-secondary"></i>
                <h5>Belum ada feedback yang ditemukan</h5>
                <p class="mb-0">Silakan klik "Buat Feedback Baru" untuk menyampaikan masukan pelayanan keuangan.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($feedbackList as $fb): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">
                                <i class="fa-solid fa-user me-2 text-secondary"></i>
                                <?= !empty($fb['nama_jemaat']) ? htmlspecialchars($fb['nama_jemaat']) : 'Jemaat / Pengguna' ?>
                            </h6>
                            <span class="text-muted small">
                                <i class="fa-solid fa-clock me-1"></i><?= date('d M Y H:i', strtotime($fb['tanggal'])) ?>
                            </span>
                        </div>
                        <div>
                            <?php if ($fb['status_tanggapan'] === 'Responded'): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    <i class="fa-solid fa-check-double me-1"></i>Responded
                                </span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2">
                                    <i class="fa-solid fa-hourglass-half me-1"></i>Pending
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Isi Masukan -->
                    <div class="bg-light p-3 rounded mb-3">
                        <p class="mb-0 text-dark" style="white-space: pre-line;"><?= htmlspecialchars($fb['isi_masukan']) ?></p>
                    </div>

                    <!-- Tanggapan Internal -->
                    <?php if (!empty($fb['tanggapan_internal'])): ?>
                        <div class="border-start border-4 border-primary ps-3 py-2 bg-primary-subtle rounded-end mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-primary small">
                                    <i class="fa-solid fa-reply me-1"></i>Tanggapan Pengurus (<?= htmlspecialchars($fb['responder_username'] ?? 'Pengurus') ?> - <?= htmlspecialchars($fb['responder_role'] ?? 'Role') ?>)
                                </span>
                                <?php if (!empty($fb['responded_at'])): ?>
                                    <span class="text-muted small" style="font-size: 0.75rem;"><?= date('d M Y H:i', strtotime($fb['responded_at'])) ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="mb-0 text-dark small" style="white-space: pre-line;"><?= htmlspecialchars($fb['tanggapan_internal']) ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Action for Gembala & Bendahara -->
                    <?php if (($role === 'Gembala' || $role === 'Bendahara')): ?>
                        <div class="d-flex justify-content-end mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTanggap<?= $fb['id'] ?>">
                                <i class="fa-solid fa-reply me-1"></i><?= !empty($fb['tanggapan_internal']) ? 'Edit Tanggapan' : 'Beri Tanggapan' ?>
                            </button>
                        </div>

                        <!-- Modal Tanggapan -->
                        <div class="modal fade" id="modalTanggap<?= $fb['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <form method="POST" action="tanggap.php">
                                        <input type="hidden" name="feedback_id" value="<?= $fb['id'] ?>">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title fw-bold"><i class="fa-solid fa-reply me-2"></i>Tanggap Masukan Pelayanan</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-muted mb-2">Masukan dari Jemaat:</p>
                                            <div class="bg-light p-2 rounded mb-3 small">
                                                "<?= htmlspecialchars(mb_strimwidth($fb['isi_masukan'], 0, 150, '...')) ?>"
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Tanggapan / Jawaban Internal</label>
                                                <textarea name="tanggapan_internal" rows="4" class="form-control" placeholder="Tuliskan jawaban atau penjelasan resmi atas masukan jemaat..." required><?= htmlspecialchars($fb['tanggapan_internal'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary btn-sm fw-semibold">
                                                <i class="fa-solid fa-paper-plane me-1"></i>Simpan & Kirim Tanggapan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
