<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();
$role = $user['role'];

// Jemaat role gets redirected to Public Dashboard Transparansi Jemaat
if ($role === 'Jemaat') {
    include __DIR__ . '/jemaat.php';
    exit();
}

$pdo = get_db_connection();

// Filter Periode Handling
$tahun = isset($_GET['tahun']) && !empty($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$bulan = isset($_GET['bulan']) && $_GET['bulan'] !== '' ? (int)$_GET['bulan'] : null;
$start_date = isset($_GET['start_date']) && !empty($_GET['start_date']) ? $_GET['start_date'] : null;
$end_date = isset($_GET['end_date']) && !empty($_GET['end_date']) ? $_GET['end_date'] : null;

// 1. Real-time Total Kas Balance (Akumulasi Keseluruhan)
$stmtKas = $pdo->query("
    SELECT 
        SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS total_masuk,
        SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS total_keluar
    FROM transaksi
");
$kasData = $stmtKas->fetch();
$total_masuk_all = floatval($kasData['total_masuk'] ?? 0);
$total_keluar_all = floatval($kasData['total_keluar'] ?? 0);
$saldo_kas_all = $total_masuk_all - $total_keluar_all;

// 2. Filtered Kas Masuk & Keluar (Sesuai Filter Periode)
$whereClause = "WHERE 1=1";
$params = [];

if ($start_date && $end_date) {
    $whereClause .= " AND (tanggal BETWEEN :start_date AND :end_date)";
    $params['start_date'] = $start_date;
    $params['end_date'] = $end_date;
} else {
    $whereClause .= " AND YEAR(tanggal) = :tahun";
    $params['tahun'] = $tahun;
    if ($bulan) {
        $whereClause .= " AND MONTH(tanggal) = :bulan";
        $params['bulan'] = $bulan;
    }
}

$stmtFiltered = $pdo->prepare("
    SELECT 
        SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS masuk_filter,
        SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS keluar_filter,
        COUNT(*) AS total_transaksi
    FROM transaksi
    $whereClause
");
$stmtFiltered->execute($params);
$filteredData = $stmtFiltered->fetch();

$masuk_filter = floatval($filteredData['masuk_filter'] ?? 0);
$keluar_filter = floatval($filteredData['keluar_filter'] ?? 0);
$total_transaksi = (int)($filteredData['total_transaksi'] ?? 0);
$saldo_filter = $masuk_filter - $keluar_filter;

// 3. Agregat Tren Bulanan 12 Bulan (Bar Chart)
$stmtMonthly = $pdo->prepare("
    SELECT 
        MONTH(tanggal) AS bulan,
        SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS total_masuk,
        SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS total_keluar
    FROM transaksi
    WHERE YEAR(tanggal) = :tahun
    GROUP BY MONTH(tanggal)
    ORDER BY bulan ASC
");
$stmtMonthly->execute(['tahun' => $tahun]);
$monthlyRaw = $stmtMonthly->fetchAll();

$monthlyMasuk = array_fill(1, 12, 0);
$monthlyKeluar = array_fill(1, 12, 0);
foreach ($monthlyRaw as $m) {
    $b = (int)$m['bulan'];
    $monthlyMasuk[$b] = floatval($m['total_masuk']);
    $monthlyKeluar[$b] = floatval($m['total_keluar']);
}

// 4. Agregat per Kategori Akun
$stmtKatMasuk = $pdo->prepare("
    SELECT kategori, SUM(jumlah) AS total 
    FROM transaksi 
    $whereClause AND jenis_kas = 'Masuk'
    GROUP BY kategori
    ORDER BY total DESC
");
$stmtKatMasuk->execute($params);
$katMasukList = $stmtKatMasuk->fetchAll();

$stmtKatKeluar = $pdo->prepare("
    SELECT kategori, SUM(jumlah) AS total 
    FROM transaksi 
    $whereClause AND jenis_kas = 'Keluar'
    GROUP BY kategori
    ORDER BY total DESC
");
$stmtKatKeluar->execute($params);
$katKeluarList = $stmtKatKeluar->fetchAll();

// 5. Data Item Pending Approval / Verification
$stmtAnggaranPending = $pdo->query("SELECT COUNT(*) FROM anggaran WHERE status_approval = 'Pending'");
$pending_anggaran = (int)$stmtAnggaranPending->fetchColumn();

$stmtProposalSubmitted = $pdo->query("SELECT COUNT(*) FROM proposal_kegiatan WHERE status = 'Submitted'");
$pending_proposal = (int)$stmtProposalSubmitted->fetchColumn();

$total_pending = $pending_anggaran + $pending_proposal;

// 6. Total Jemaat
$stmtJemaat = $pdo->query("SELECT COUNT(*) FROM jemaat");
$total_jemaat = (int)$stmtJemaat->fetchColumn();

$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

include __DIR__ . '/../../includes/header.php';
?>

<style>
@media print {
    .no-print, .btn, form, sidebar, header, .sidebar { display: none !important; }
    .card { border: 1px solid #ddd !important; box-shadow: none !important; }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-chart-line text-primary me-2"></i>Executive Dashboard</h3>
        <p class="text-muted small mb-0">Pengawasan Tren Keuangan & Analitik Kas untuk <strong><?= htmlspecialchars($user['username']) ?></strong> (<span class="badge bg-primary"><?= htmlspecialchars($role) ?></span>)</p>
    </div>

    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="fa-solid fa-print me-1"></i>Cetak Laporan
        </button>
        <?php if ($role === 'Bendahara'): ?>
            <a href="../transaksi/tambah.php" class="btn btn-primary btn-sm fw-semibold">
                <i class="fa-solid fa-plus me-1"></i>Catat Transaksi
            </a>
        <?php elseif ($role === 'Gembala'): ?>
            <a href="../anggaran/index.php" class="btn btn-warning btn-sm fw-semibold text-dark">
                <i class="fa-solid fa-file-signature me-1"></i>Review Anggaran (<?= $pending_anggaran ?>)
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filter Periode Form -->
<div class="card border-0 shadow-sm p-3 mb-4 no-print">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-2">
            <label class="form-label small fw-bold text-muted mb-1">Tahun</label>
            <select name="tahun" class="select-clean">
                <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                    <option value="<?= $y ?>" <?= $tahun === $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold text-muted mb-1">Bulan</label>
            <select name="bulan" class="select-clean">
                <option value="">-- Semua Bulan --</option>
                <?php foreach ($namaBulan as $num => $name): ?>
                    <option value="<?= $num ?>" <?= $bulan === $num ? 'selected' : '' ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-muted mb-1">Rentang Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?= htmlspecialchars($start_date ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold text-muted mb-1">Rentang Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?= htmlspecialchars($end_date ?? '') ?>">
        </div>
        <div class="col-md-2 d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                <i class="fa-solid fa-filter me-1"></i>Filter
            </button>
            <a href="index.php" class="btn btn-outline-secondary btn-sm" title="Reset Filter"><i class="fa-solid fa-rotate"></i></a>
        </div>
    </form>
</div>

<!-- Stat Cards Executive -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-primary border-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Saldo Kas Total (Realtime)</span>
                    <h4 class="fw-bold text-primary my-1">Rp <?= number_format($saldo_kas_all, 0, ',', '.') ?></h4>
                    <span class="text-muted small" style="font-size: 0.75rem;">Akumulasi Keseluruhan</span>
                </div>
                <div class="rounded-circle bg-primary-subtle p-3 text-primary">
                    <i class="fa-solid fa-wallet fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-success border-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Total Pemasukan (Filter)</span>
                    <h4 class="fw-bold text-success my-1">Rp <?= number_format($masuk_filter, 0, ',', '.') ?></h4>
                    <span class="text-muted small" style="font-size: 0.75rem;">Periode Terpilih</span>
                </div>
                <div class="rounded-circle bg-success-subtle p-3 text-success">
                    <i class="fa-solid fa-arrow-down-long fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-danger border-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Total Pengeluaran (Filter)</span>
                    <h4 class="fw-bold text-danger my-1">Rp <?= number_format($keluar_filter, 0, ',', '.') ?></h4>
                    <span class="text-muted small" style="font-size: 0.75rem;">Surplus/Defisit: Rp <?= number_format($saldo_filter, 0, ',', '.') ?></span>
                </div>
                <div class="rounded-circle bg-danger-subtle p-3 text-danger">
                    <i class="fa-solid fa-arrow-up-long fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-warning border-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Pending Review</span>
                    <h4 class="fw-bold text-warning my-1"><?= $total_pending ?> Item</h4>
                    <span class="text-muted small" style="font-size: 0.75rem;">Anggaran: <?= $pending_anggaran ?> | Proposal: <?= $pending_proposal ?></span>
                </div>
                <div class="rounded-circle bg-warning-subtle p-3 text-warning">
                    <i class="fa-solid fa-clock-history fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Visual Chart.js Section -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-chart-column text-primary me-2"></i>Tren Pemasukan vs Pengeluaran Bulanan (<?= $tahun ?>)</h5>
                <span class="badge bg-primary-subtle text-primary">Bar Chart Analitik</span>
            </div>
            <div style="position: relative; height: 300px;">
                <canvas id="chartTrenKas"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-pie-chart text-info me-2"></i>Komposisi Pengeluaran</h5>
            <div style="position: relative; height: 260px;">
                <canvas id="chartKategoriKeluar"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Agregat Summary Kategori Kas -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3 text-success"><i class="fa-solid fa-circle-down me-2"></i>Rincian Pemasukan per Kategori Akun</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori Akun</th>
                            <th class="text-end">Jumlah (Rp)</th>
                            <th class="text-end">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($katMasukList)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data transaksi masuk pada periode ini</td></tr>
                        <?php else: ?>
                            <?php foreach ($katMasukList as $km): 
                                $persen = $masuk_filter > 0 ? ($km['total'] / $masuk_filter) * 100 : 0;
                            ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($km['kategori']) ?></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format($km['total'], 0, ',', '.') ?></td>
                                    <td class="text-end small"><?= number_format($persen, 1) ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3 text-danger"><i class="fa-solid fa-circle-up me-2"></i>Rincian Pengeluaran per Kategori Akun</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori Akun</th>
                            <th class="text-end">Jumlah (Rp)</th>
                            <th class="text-end">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($katKeluarList)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data transaksi keluar pada periode ini</td></tr>
                        <?php else: ?>
                            <?php foreach ($katKeluarList as $kk): 
                                $persen = $keluar_filter > 0 ? ($kk['total'] / $keluar_filter) * 100 : 0;
                            ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($kk['kategori']) ?></td>
                                    <td class="text-end fw-bold text-danger">Rp <?= number_format($kk['total'], 0, ',', '.') ?></td>
                                    <td class="text-end small"><?= number_format($persen, 1) ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Bar Chart Tren Pemasukan vs Pengeluaran
    const ctxBar = document.getElementById('chartTrenKas').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Pemasukan Kas',
                    data: <?= json_encode(array_values($monthlyMasuk)) ?>,
                    backgroundColor: 'rgba(25, 135, 84, 0.8)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Pengeluaran Kas',
                    data: <?= json_encode(array_values($monthlyKeluar)) ?>,
                    backgroundColor: 'rgba(220, 53, 69, 0.8)',
                    borderColor: 'rgba(220, 53, 69, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                    }
                }
            }
        }
    });

    // 2. Pie/Doughnut Chart Komposisi Pengeluaran
    const ctxPie = document.getElementById('chartKategoriKeluar').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($katKeluarList, 'kategori')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($katKeluarList, 'total')) ?>,
                backgroundColor: ['#dc3545', '#0d6efd', '#ffc107', '#198754', '#0dcaf0', '#6c757d', '#6610f2']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
