<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Sekretaris', 'Bendahara', 'Gembala']);
$current_user = get_current_user_data();

$pdo = get_db_connection();
$stmt = $pdo->query("SELECT p.*, u.username as pembuat FROM proposal_kegiatan p LEFT JOIN users u ON p.created_by = u.id ORDER BY p.id DESC");
$proposals = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-file-lines text-primary me-2"></i>Proposal & Dokumen Kegiatan</h3>
        <p class="text-muted small mb-0">Daftar pengajuan proposal administrasi kegiatan gereja</p>
    </div>
    <?php if ($current_user['role'] === 'Sekretaris'): ?>
        <a href="tambah.php" class="btn btn-primary fw-semibold"><i class="fa-solid fa-plus me-1"></i>Ajukan Proposal Baru</a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Judul Kegiatan</th>
                    <th>Tgl Pelaksanaan</th>
                    <th>Estimasi Biaya</th>
                    <th>Dokumen Proposal</th>
                    <th>Status</th>
                    <th>Pengaju</th>
                    <th>Tgl Pengajuan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($proposals)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada proposal kegiatan yang diajukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($proposals as $idx => $p): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['judul_kegiatan']) ?></td>
                            <td><?= date('d M Y', strtotime($p['tanggal_pelaksanaan'])) ?></td>
                            <td class="fw-bold text-success">Rp <?= number_format($p['estimasi_biaya'], 0, ',', '.') ?></td>
                            <td>
                                <?php if (!empty($p['file_proposal'])): ?>
                                    <a href="<?= BASE_URL ?>uploads/proposals/<?= htmlspecialchars($p['file_proposal']) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-download me-1"></i>Unduh Dokumen</a>
                                <?php else: ?>
                                    <span class="text-muted small">Tidak Ada Berkas</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badge_class = 'secondary';
                                if ($p['status'] === 'Submitted') $badge_class = 'warning text-dark';
                                elseif ($p['status'] === 'Verified') $badge_class = 'success';
                                ?>
                                <span class="badge bg-<?= $badge_class ?>"><?= htmlspecialchars($p['status']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($p['pembuat'] ?: 'Sekretaris') ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
