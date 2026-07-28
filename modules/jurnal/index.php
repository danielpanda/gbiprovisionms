<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara', 'Gembala']);
$current_user = get_current_user_data();
$role = $current_user['role'];

$pdo = get_db_connection();

// Filters
$tgl_mulai = trim($_GET['tgl_mulai'] ?? '');
$tgl_selesai = trim($_GET['tgl_selesai'] ?? '');

$whereClause = ["1=1"];
$params = [];

if (!empty($tgl_mulai)) {
    $whereClause[] = "j.tanggal >= ?";
    $params[] = $tgl_mulai;
}

if (!empty($tgl_selesai)) {
    $whereClause[] = "j.tanggal <= ?";
    $params[] = $tgl_selesai;
}

$whereSql = implode(" AND ", $whereClause);

// Query Jurnal Umum
$stmt = $pdo->prepare("
    SELECT j.*, t.no_transaksi, t.jenis_kas 
    FROM jurnal j
    LEFT JOIN transaksi t ON j.transaksi_id = t.id
    WHERE $whereSql
    ORDER BY j.tanggal ASC, j.id ASC
");
$stmt->execute($params);
$jurnal_entries = $stmt->fetchAll();

// Total Debet & Kredit
$total_debet = 0;
$total_kredit = 0;

foreach ($jurnal_entries as $entry) {
    $total_debet += floatval($entry['debet']);
    $total_kredit += floatval($entry['kredit']);
}

$is_balanced = (abs($total_debet - $total_kredit) < 0.01);

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-book-journal-whills me-2 text-primary"></i>Jurnal Umum (General Journal)</h3>
        <p class="text-muted small mb-0">Catatan kronologis entri pembukuan ganda seimbang (Debet & Kredit)</p>
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <a href="../transaksi/index.php" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="fa-solid fa-money-bill-transfer me-1"></i>Lihat Transaksi Kas
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" class="form-control form-select-sm" value="<?= htmlspecialchars($tgl_mulai) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" class="form-control form-select-sm" value="<?= htmlspecialchars($tgl_selesai) ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Filter Jurnal</button>
                <a href="index.php" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate-right me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Total Keseimbangan Banner -->
<div class="alert <?= $is_balanced ? 'alert-success-subtle text-success border-success-subtle' : 'alert-danger-subtle text-danger border-danger-subtle' ?> d-flex align-items-center justify-content-between p-3 mb-4 rounded shadow-sm">
    <div class="d-flex align-items-center">
        <i class="fa-solid <?= $is_balanced ? 'fa-circle-check text-success' : 'fa-triangle-exclamation text-danger' ?> fa-2x me-3"></i>
        <div>
            <h6 class="fw-bold mb-0">Status Keseimbangan Jurnal: <?= $is_balanced ? 'BALANCED (SEIMBANG)' : 'UNBALANCED (TIDAK SEIMBANG)' ?></h6>
            <small>Total Debet dan Kredit harus memiliki jumlah yang persis sama.</small>
        </div>
    </div>
    <div class="text-end">
        <span class="d-block small">Selisih: <strong>Rp <?= number_format(abs($total_debet - $total_kredit), 0, ',', '.') ?></strong></span>
    </div>
</div>

<!-- Table Jurnal -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Tanggal</th>
                        <th>No Transaksi</th>
                        <th>Nama Akun</th>
                        <th>Keterangan</th>
                        <th class="text-end">Debet (Rp)</th>
                        <th class="text-end pe-3">Kredit (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jurnal_entries)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada entri jurnal umum yang tercatat.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($jurnal_entries as $idx => $entry): ?>
                            <tr>
                                <td class="ps-3 font-monospace small"><?= $idx + 1 ?></td>
                                <td class="small"><?= date('d/m/Y', strtotime($entry['tanggal'])) ?></td>
                                <td class="font-monospace small fw-bold text-primary">
                                    <?= htmlspecialchars($entry['no_transaksi'] ?: '-') ?>
                                </td>
                                <td>
                                    <?php if (floatval($entry['debet']) > 0): ?>
                                        <span class="fw-bold text-dark"><?= htmlspecialchars($entry['akun']) ?></span>
                                    <?php else: ?>
                                        <span class="ps-4 text-secondary"><?= htmlspecialchars($entry['akun']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($entry['keterangan']) ?></small>
                                </td>
                                <td class="text-end fw-semibold text-success">
                                    <?= floatval($entry['debet']) > 0 ? 'Rp ' . number_format($entry['debet'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="text-end pe-3 fw-semibold text-danger">
                                    <?= floatval($entry['kredit']) > 0 ? 'Rp ' . number_format($entry['kredit'], 0, ',', '.') : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light border-top">
                    <tr class="fw-bold">
                        <td colspan="5" class="ps-3 text-uppercase">Total Pembukuan Jurnal</td>
                        <td class="text-end text-success">Rp <?= number_format($total_debet, 0, ',', '.') ?></td>
                        <td class="text-end pe-3 text-danger">Rp <?= number_format($total_kredit, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
