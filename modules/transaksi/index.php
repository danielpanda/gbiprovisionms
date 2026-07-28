<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara', 'Gembala']);
$current_user = get_current_user_data();
$role = $current_user['role'];

$pdo = get_db_connection();

// Filters
$jenis_filter = trim($_GET['jenis'] ?? '');
$search = trim($_GET['search'] ?? '');
$tgl_mulai = trim($_GET['tgl_mulai'] ?? '');
$tgl_selesai = trim($_GET['tgl_selesai'] ?? '');

// Build Query
$whereClause = ["1=1"];
$params = [];

if (!empty($jenis_filter) && in_array($jenis_filter, ['Masuk', 'Keluar'])) {
    $whereClause[] = "t.jenis_kas = ?";
    $params[] = $jenis_filter;
}

if (!empty($search)) {
    $whereClause[] = "(t.no_transaksi LIKE ? OR t.kategori LIKE ? OR t.keterangan LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($tgl_mulai)) {
    $whereClause[] = "t.tanggal >= ?";
    $params[] = $tgl_mulai;
}

if (!empty($tgl_selesai)) {
    $whereClause[] = "t.tanggal <= ?";
    $params[] = $tgl_selesai;
}

$whereSql = implode(" AND ", $whereClause);

// Fetch Transactions
$stmt = $pdo->prepare("
    SELECT t.*, u.username AS pembuat 
    FROM transaksi t
    LEFT JOIN users u ON t.created_by = u.id
    WHERE $whereSql
    ORDER BY t.tanggal DESC, t.id DESC
");
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Kalkulasi Total Real-Time (Tanpa Filter untuk Overall Balance Card)
$stmtTotal = $pdo->query("
    SELECT 
        SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS total_masuk,
        SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS total_keluar
    FROM transaksi
");
$totals = $stmtTotal->fetch();
$total_masuk = floatval($totals['total_masuk'] ?? 0);
$total_keluar = floatval($totals['total_keluar'] ?? 0);
$saldo_kas = $total_masuk - $total_keluar;

$flash = get_flash_message();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-money-bill-transfer me-2 text-primary"></i>Transaksi Kas Gereja</h3>
        <p class="text-muted small mb-0">Pencatatan kas masuk & keluar dilengkapi bukti fisik dan otomatisasi pembukuan jurnal</p>
    </div>
    
    <?php if ($role === 'Bendahara'): ?>
        <a href="tambah.php" class="btn btn-primary btn-sm fw-semibold">
            <i class="fa-solid fa-plus me-1"></i>Catat Transaksi Baru
        </a>
    <?php endif; ?>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Real-time Balance Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Kas Masuk</small>
                        <h4 class="fw-bold text-success mb-0 mt-1">Rp <?= number_format($total_masuk, 0, ',', '.') ?></h4>
                    </div>
                    <div class="rounded-circle bg-success-subtle p-3 text-success">
                        <i class="fa-solid fa-arrow-down-long fa-lg"></i>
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
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Kas Keluar</small>
                        <h4 class="fw-bold text-danger mb-0 mt-1">Rp <?= number_format($total_keluar, 0, ',', '.') ?></h4>
                    </div>
                    <div class="rounded-circle bg-danger-subtle p-3 text-danger">
                        <i class="fa-solid fa-arrow-up-long fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Saldo Kas Net Saat Ini</small>
                        <h4 class="fw-bold text-primary mb-0 mt-1">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></h4>
                    </div>
                    <div class="rounded-circle bg-primary-subtle p-3 text-primary">
                        <i class="fa-solid fa-wallet fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Kas</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">-- Semua Jenis Kas --</option>
                    <option value="Masuk" <?= $jenis_filter === 'Masuk' ? 'selected' : '' ?>>Kas Masuk (Penerimaan)</option>
                    <option value="Keluar" <?= $jenis_filter === 'Keluar' ? 'selected' : '' ?>>Kas Keluar (Pengeluaran)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" class="form-control form-select-sm" value="<?= htmlspecialchars($tgl_mulai) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" class="form-control form-select-sm" value="<?= htmlspecialchars($tgl_selesai) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Filter</button>
                <a href="index.php" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate-right me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Table Transaksi -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Jumlah (Rp)</th>
                        <th>Bukti</th>
                        <th>Keterangan</th>
                        <th>Operator</th>
                        <?php if ($role === 'Bendahara'): ?>
                            <th class="text-end pe-3">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="<?= $role === 'Bendahara' ? 9 : 8 ?>" class="text-center py-4 text-muted">
                                Belum ada data transaksi kas yang tercatat.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $trx): ?>
                            <tr>
                                <td class="ps-3 font-monospace fw-bold small text-primary">
                                    <?= htmlspecialchars($trx['no_transaksi']) ?>
                                </td>
                                <td class="small">
                                    <?= date('d/m/Y', strtotime($trx['tanggal'])) ?>
                                </td>
                                <td>
                                    <?php if ($trx['jenis_kas'] === 'Masuk'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold">
                                            <i class="fa-solid fa-arrow-down-long me-1"></i>Masuk
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold">
                                            <i class="fa-solid fa-arrow-up-long me-1"></i>Keluar
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold">
                                    <?= htmlspecialchars($trx['kategori']) ?>
                                </td>
                                <td class="fw-bold <?= $trx['jenis_kas'] === 'Masuk' ? 'text-success' : 'text-danger' ?>">
                                    Rp <?= number_format($trx['jumlah'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if (!empty($trx['bukti_lampiran'])): ?>
                                        <?php 
                                            $ext = strtolower(pathinfo($trx['bukti_lampiran'], PATHINFO_EXTENSION));
                                            $filePath = '../../uploads/bukti_transaksi/' . htmlspecialchars($trx['bukti_lampiran']);
                                        ?>
                                        <?php if (in_array($ext, ['jpg', 'jpeg', 'png'])): ?>
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalBukti<?= $trx['id'] ?>">
                                                <i class="fa-solid fa-image me-1"></i>Lihat Bukti
                                            </button>

                                            <!-- Modal Bukti Gambar -->
                                            <div class="modal fade" id="modalBukti<?= $trx['id'] ?>" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold">Bukti Transaksi: <?= htmlspecialchars($trx['no_transaksi']) ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img src="<?= $filePath ?>" class="img-fluid rounded border" alt="Bukti Transaksi">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a href="<?= $filePath ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Buka Ukuran Penuh</a>
                                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <a href="<?= $filePath ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="fa-solid fa-file-pdf me-1"></i>Lihat PDF
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?= htmlspecialchars($trx['keterangan'] ?: '-') ?></small>
                                </td>
                                <td>
                                    <small class="text-muted"><?= htmlspecialchars($trx['pembuat'] ?: 'System') ?></small>
                                </td>
                                <?php if ($role === 'Bendahara'): ?>
                                    <td class="text-end pe-3">
                                        <a href="edit.php?id=<?= $trx['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit Transaksi">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $trx['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Menghapus transaksi ini juga akan menghapus entri jurnal terkait. Lanjutkan?');" title="Hapus Transaksi">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
