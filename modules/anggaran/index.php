<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara', 'Gembala']);
$current_user = get_current_user_data();
$role = $current_user['role'];

$pdo = get_db_connection();

// Ambil opsi daftar tahun anggaran yang ada di DB
$stmtYears = $pdo->query("SELECT DISTINCT tahun FROM anggaran ORDER BY tahun DESC");
$available_years = $stmtYears->fetchAll(PDO::FETCH_COLUMN);

$selected_year = intval($_GET['tahun'] ?? date('Y'));

if (empty($available_years) && !in_array(date('Y'), $available_years)) {
    $available_years[] = date('Y');
} elseif (!in_array($selected_year, $available_years)) {
    $available_years[] = $selected_year;
    rsort($available_years);
}

// Ambil item anggaran berdasarkan tahun pilihan
$stmtAnggaran = $pdo->prepare("
    SELECT a.*, 
           u1.username AS pembuat, 
           u2.username AS penyetujui
    FROM anggaran a
    LEFT JOIN users u1 ON a.created_by = u1.id
    LEFT JOIN users u2 ON a.approved_by = u2.id
    WHERE a.tahun = ?
    ORDER BY a.id DESC
");
$stmtAnggaran->execute([$selected_year]);
$items = $stmtAnggaran->fetchAll();

// Kalkulasi Statistik Ringkasan
$total_approved = 0;
$total_pending = 0;
$total_rejected = 0;
$count_pending = 0;
$count_rejected = 0;

foreach ($items as $item) {
    if ($item['status_approval'] === 'Approved') {
        $total_approved += floatval($item['jumlah_anggaran']);
    } elseif ($item['status_approval'] === 'Pending') {
        $total_pending += floatval($item['jumlah_anggaran']);
        $count_pending++;
    } elseif ($item['status_approval'] === 'Rejected') {
        $total_rejected += floatval($item['jumlah_anggaran']);
        $count_rejected++;
    }
}

$flash = get_flash_message();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-calculator me-2 text-primary"></i>Perencanaan & Approval Anggaran</h3>
        <p class="text-muted small mb-0">Pengelolaan draft anggaran tahunan oleh Bendahara dan peninjauan oleh Gembala</p>
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <form action="" method="GET" class="d-flex align-items-center me-2">
            <label class="me-2 fw-semibold text-nowrap small"><i class="fa-solid fa-filter me-1"></i>Tahun:</label>
            <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($available_years as $y): ?>
                    <option value="<?= $y ?>" <?= ($y == $selected_year) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if ($role === 'Bendahara'): ?>
            <a href="tambah.php" class="btn btn-primary btn-sm fw-semibold"><i class="fa-solid fa-plus me-1"></i>Ajukan Draft Anggaran</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Anggaran Approved</small>
                        <h4 class="fw-bold text-success mb-0 mt-1">Rp <?= number_format($total_approved, 0, ',', '.') ?></h4>
                    </div>
                    <div class="rounded-circle bg-success-subtle p-3 text-success">
                        <i class="fa-solid fa-circle-check fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-warning">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Draft Menunggu (<?= $count_pending ?> Item)</small>
                        <h4 class="fw-bold text-warning mb-0 mt-1">Rp <?= number_format($total_pending, 0, ',', '.') ?></h4>
                    </div>
                    <div class="rounded-circle bg-warning-subtle p-3 text-warning">
                        <i class="fa-solid fa-clock fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-danger">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Ditolak / Revisi (<?= $count_rejected ?> Item)</small>
                        <h4 class="fw-bold text-danger mb-0 mt-1">Rp <?= number_format($total_rejected, 0, ',', '.') ?></h4>
                    </div>
                    <div class="rounded-circle bg-danger-subtle p-3 text-danger">
                        <i class="fa-solid fa-circle-xmark fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">No</th>
                        <th>Pos / Kategori Anggaran</th>
                        <th>Jumlah (Rp)</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Pengusul / Penyetujui</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data anggaran untuk tahun <?= htmlspecialchars($selected_year) ?>.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($items as $idx => $item): ?>
                            <tr>
                                <td class="ps-3 font-monospace small"><?= $idx + 1 ?></td>
                                <td>
                                    <span class="fw-bold d-block text-dark"><?= htmlspecialchars($item['nama_pos']) ?></span>
                                    <small class="text-muted">Tahun <?= htmlspecialchars($item['tahun']) ?></small>
                                </td>
                                <td class="fw-semibold text-primary">
                                    Rp <?= number_format($item['jumlah_anggaran'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($item['keterangan'] ?: '-') ?></small>
                                    <?php if (!empty($item['catatan_revisi'])): ?>
                                        <div class="mt-1 p-2 bg-warning-subtle text-dark rounded small">
                                            <i class="fa-solid fa-comment-dots me-1 text-warning"></i>
                                            <strong>Catatan Gembala:</strong> <?= htmlspecialchars($item['catatan_revisi']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($item['status_approval'] === 'Approved'): ?>
                                        <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Approved</span>
                                    <?php elseif ($item['status_approval'] === 'Rejected'): ?>
                                        <span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i>Rejected</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-hourglass-half me-1"></i>Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="d-block"><strong>Draft:</strong> <?= htmlspecialchars($item['pembuat'] ?: 'System') ?></small>
                                    <?php if ($item['penyetujui']): ?>
                                        <small class="d-block text-muted"><strong>Gembala:</strong> <?= htmlspecialchars($item['penyetujui']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-3">
                                    <?php if ($role === 'Bendahara'): ?>
                                        <?php if ($item['status_approval'] !== 'Approved'): ?>
                                            <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit / Resubmit">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                            <a href="hapus.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus pos anggaran ini?');" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary small">Locked</span>
                                        <?php endif; ?>
                                    <?php elseif ($role === 'Gembala'): ?>
                                        <?php if ($item['status_approval'] === 'Pending' || $item['status_approval'] === 'Rejected'): ?>
                                            <div class="btn-group btn-group-sm">
                                                <form action="approval.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-success" title="Approve Pos Anggaran">
                                                        <i class="fa-solid fa-check me-1"></i>Approve
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalReject<?= $item['id'] ?>" title="Reject + Catatan">
                                                    <i class="fa-solid fa-xmark me-1"></i>Reject
                                                </button>
                                            </div>

                                            <!-- Modal Reject -->
                                            <div class="modal fade text-start" id="modalReject<?= $item['id'] ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="approval.php" method="POST">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title fw-bold">Penolakan / Catatan Revisi Anggaran</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-content-body p-3">
                                                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                                <input type="hidden" name="action" value="reject">
                                                                <p class="small text-muted mb-2">
                                                                    Pos Anggaran: <strong><?= htmlspecialchars($item['nama_pos']) ?></strong> (Rp <?= number_format($item['jumlah_anggaran'], 0, ',', '.') ?>)
                                                                </p>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">Catatan Revisi untuk Bendahara (Wajib)</label>
                                                                    <textarea name="catatan_revisi" class="form-control" rows="3" placeholder="Masukkan alasan penolakan atau instruksi revisi anggaran..." required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-paper-plane me-1"></i>Kirim Penolakan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-check me-1"></i>Approved</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
