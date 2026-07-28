<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara', 'Gembala']);
$current_user = get_current_user_data();
$role = $current_user['role'];

$pdo = get_db_connection();

// Ambil daftar seluruh akun yang pernah dipakai di Jurnal
$stmtAkun = $pdo->query("SELECT DISTINCT akun FROM jurnal ORDER BY (akun = 'Kas') DESC, akun ASC");
$daftar_akun = $stmtAkun->fetchAll(PDO::FETCH_COLUMN);

if (empty($daftar_akun)) {
    $daftar_akun = ['Kas'];
}

$selected_akun = trim($_GET['akun'] ?? ($daftar_akun[0] ?? 'Kas'));
$tgl_mulai = trim($_GET['tgl_mulai'] ?? '');
$tgl_selesai = trim($_GET['tgl_selesai'] ?? '');

// Hitung Saldo Awal sebelum tanggal mulai jika tgl_mulai diset
$saldo_awal = 0;
if (!empty($tgl_mulai)) {
    $stmtAwal = $pdo->prepare("
        SELECT SUM(debet) AS sum_debet, SUM(kredit) AS sum_kredit
        FROM jurnal
        WHERE akun = ? AND tanggal < ?
    ");
    $stmtAwal->execute([$selected_akun, $tgl_mulai]);
    $resAwal = $stmtAwal->fetch();
    $sum_deb_awal = floatval($resAwal['sum_debet'] ?? 0);
    $sum_kred_awal = floatval($resAwal['sum_kredit'] ?? 0);

    if ($selected_akun === 'Kas') {
        $saldo_awal = $sum_deb_awal - $sum_kred_awal;
    } else {
        $saldo_awal = $sum_kred_awal - $sum_deb_awal;
    }
}

// Fetch Rincian Mutasi Buku Besar untuk Akun terpilih
$whereClause = ["j.akun = ?"];
$params = [$selected_akun];

if (!empty($tgl_mulai)) {
    $whereClause[] = "j.tanggal >= ?";
    $params[] = $tgl_mulai;
}
if (!empty($tgl_selesai)) {
    $whereClause[] = "j.tanggal <= ?";
    $params[] = $tgl_selesai;
}

$whereSql = implode(" AND ", $whereClause);

$stmtLedger = $pdo->prepare("
    SELECT j.*, t.no_transaksi 
    FROM jurnal j
    LEFT JOIN transaksi t ON j.transaksi_id = t.id
    WHERE $whereSql
    ORDER BY j.tanggal ASC, j.id ASC
");
$stmtLedger->execute($params);
$ledger_items = $stmtLedger->fetchAll();

// Calculate Totals & Running Balance
$total_mutasi_debet = 0;
$total_mutasi_kredit = 0;
$running_balance = $saldo_awal;

foreach ($ledger_items as &$item) {
    $deb = floatval($item['debet']);
    $kred = floatval($item['kredit']);
    
    $total_mutasi_debet += $deb;
    $total_mutasi_kredit += $kred;

    if ($selected_akun === 'Kas') {
        $running_balance += ($deb - $kred);
    } else {
        $running_balance += ($kred - $deb);
    }
    $item['saldo_berjalan'] = $running_balance;
}
unset($item);

$saldo_akhir = $running_balance;

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-book me-2 text-primary"></i>Buku Besar (General Ledger)</h3>
        <p class="text-muted small mb-0">Rincian mutasi debet/kredit dan saldo berjalan untuk setiap pos akun</p>
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <a href="../jurnal/index.php" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="fa-solid fa-book-journal-whills me-1"></i>Lihat Jurnal Umum
        </a>
    </div>
</div>

<!-- Filter Akun & Periode -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilih Akun Buku Besar</label>
                <select name="akun" class="form-select form-select-sm fw-bold">
                    <?php foreach ($daftar_akun as $ak): ?>
                        <option value="<?= htmlspecialchars($ak) ?>" <?= $ak === $selected_akun ? 'selected' : '' ?>>
                            Akun: <?= htmlspecialchars($ak) ?>
                        </option>
                    <?php endforeach; ?>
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
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-magnifying-glass me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards for Selected Account -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-secondary">
            <div class="card-body py-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Saldo Awal</small>
                <h5 class="fw-bold text-dark mb-0 mt-1">Rp <?= number_format($saldo_awal, 0, ',', '.') ?></h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body py-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Mutasi Debet</small>
                <h5 class="fw-bold text-success mb-0 mt-1">Rp <?= number_format($total_mutasi_debet, 0, ',', '.') ?></h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-danger">
            <div class="card-body py-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Mutasi Kredit</small>
                <h5 class="fw-bold text-danger mb-0 mt-1">Rp <?= number_format($total_mutasi_kredit, 0, ',', '.') ?></h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body py-3">
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Saldo Akhir Akun</small>
                <h5 class="fw-bold text-primary mb-0 mt-1">Rp <?= number_format($saldo_akhir, 0, ',', '.') ?></h5>
            </div>
        </div>
    </div>
</div>

<!-- Table Ledger -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="fa-solid fa-list-check me-2 text-primary"></i>Rincian Mutasi Akun: <span class="text-primary"><?= htmlspecialchars($selected_akun) ?></span></h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">No</th>
                        <th>Tanggal</th>
                        <th>No Transaksi</th>
                        <th>Keterangan</th>
                        <th class="text-end">Debet (Rp)</th>
                        <th class="text-end">Kredit (Rp)</th>
                        <th class="text-end pe-3">Saldo Berjalan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tgl_mulai)): ?>
                        <tr class="table-secondary border-bottom">
                            <td class="ps-3 text-muted">-</td>
                            <td class="small fw-semibold"><?= date('d/m/Y', strtotime($tgl_mulai)) ?></td>
                            <td class="small text-muted">-</td>
                            <td class="fw-bold text-dark">Saldo Awal Periode</td>
                            <td class="text-end">-</td>
                            <td class="text-end">-</td>
                            <td class="text-end pe-3 fw-bold">Rp <?= number_format($saldo_awal, 0, ',', '.') ?></td>
                        </tr>
                    <?php endif; ?>

                    <?php if (empty($ledger_items)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada mutasi transaksi untuk akun <?= htmlspecialchars($selected_akun) ?>.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ledger_items as $idx => $row): ?>
                            <tr>
                                <td class="ps-3 font-monospace small"><?= $idx + 1 ?></td>
                                <td class="small"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td class="font-monospace small fw-bold text-primary">
                                    <?= htmlspecialchars($row['no_transaksi'] ?: '-') ?>
                                </td>
                                <td><small><?= htmlspecialchars($row['keterangan']) ?></small></td>
                                <td class="text-end fw-semibold text-success">
                                    <?= floatval($row['debet']) > 0 ? 'Rp ' . number_format($row['debet'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="text-end fw-semibold text-danger">
                                    <?= floatval($row['kredit']) > 0 ? 'Rp ' . number_format($row['kredit'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="text-end pe-3 fw-bold text-primary">
                                    Rp <?= number_format($row['saldo_berjalan'], 0, ',', '.') ?>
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
