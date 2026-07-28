<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();
$pdo = get_db_connection();

// Real-time Kas Balance Total
$stmtKas = $pdo->query("
    SELECT 
        SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS total_masuk,
        SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS total_keluar
    FROM transaksi
");
$kasData = $stmtKas->fetch();
$total_masuk = floatval($kasData['total_masuk'] ?? 0);
$total_keluar = floatval($kasData['total_keluar'] ?? 0);
$saldo_kas = $total_masuk - $total_keluar;

// Kas Bulan Ini
$currentYear = date('Y');
$currentMonth = date('m');
$stmtBulanIni = $pdo->prepare("
    SELECT 
        SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS masuk_bulan_ini,
        SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS keluar_bulan_ini
    FROM transaksi
    WHERE YEAR(tanggal) = :tahun AND MONTH(tanggal) = :bulan
");
$stmtBulanIni->execute(['tahun' => $currentYear, 'bulan' => $currentMonth]);
$bulanData = $stmtBulanIni->fetch();
$masuk_bulan_ini = floatval($bulanData['masuk_bulan_ini'] ?? 0);
$keluar_bulan_ini = floatval($bulanData['keluar_bulan_ini'] ?? 0);

// Agregat Bulanan Tahun Ini untuk Bar Chart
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
$stmtMonthly->execute(['tahun' => $currentYear]);
$monthlyRaw = $stmtMonthly->fetchAll();

$monthlyMasuk = array_fill(1, 12, 0);
$monthlyKeluar = array_fill(1, 12, 0);
foreach ($monthlyRaw as $m) {
    $b = (int)$m['bulan'];
    $monthlyMasuk[$b] = floatval($m['total_masuk']);
    $monthlyKeluar[$b] = floatval($m['total_keluar']);
}

// Agregat Kategori Pemasukan
$stmtKatMasuk = $pdo->prepare("
    SELECT kategori, SUM(jumlah) AS total 
    FROM transaksi 
    WHERE jenis_kas = 'Masuk' AND YEAR(tanggal) = :tahun
    GROUP BY kategori
    ORDER BY total DESC
");
$stmtKatMasuk->execute(['tahun' => $currentYear]);
$katMasukList = $stmtKatMasuk->fetchAll();

// Agregat Kategori Pengeluaran
$stmtKatKeluar = $pdo->prepare("
    SELECT kategori, SUM(jumlah) AS total 
    FROM transaksi 
    WHERE jenis_kas = 'Keluar' AND YEAR(tanggal) = :tahun
    GROUP BY kategori
    ORDER BY total DESC
");
$stmtKatKeluar->execute(['tahun' => $currentYear]);
$katKeluarList = $stmtKatKeluar->fetchAll();

$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

include __DIR__ . '/../../includes/header.php';
?>

<!-- Banner Transparansi Kas -->
<div class="card border-0 shadow-sm bg-gradient-primary text-white p-4 mb-4" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-hand-holding-heart me-2"></i>Public Dashboard Transparansi Kas Jemaat</h3>
            <p class="mb-0 text-white-50">Laporan Keuangan Gereja Transparan, Akuntabel, dan Real-time untuk Seluruh Jemaat</p>
        </div>
        <div>
            <a href="../feedback/kirim.php" class="btn btn-light btn-sm fw-semibold text-primary">
                <i class="fa-solid fa-comment-dots me-1"></i>Kirim Masukan Keuangan
            </a>
        </div>
    </div>
</div>

<!-- Stat Cards Jemaat -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-success border-4 p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Saldo Kas Gereja Real-time</span>
                    <h3 class="fw-bold text-success my-1">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></h3>
                    <span class="text-muted small">Total Kas Aktif</span>
                </div>
                <div class="rounded-circle bg-success-subtle p-3 text-success">
                    <i class="fa-solid fa-vault fa-xl"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-primary border-4 p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Penerimaan Bulan Ini (<?= $namaBulan[(int)$currentMonth] ?>)</span>
                    <h3 class="fw-bold text-primary my-1">Rp <?= number_format($masuk_bulan_ini, 0, ',', '.') ?></h3>
                    <span class="text-muted small">Persembahan & Perpuluhan</span>
                </div>
                <div class="rounded-circle bg-primary-subtle p-3 text-primary">
                    <i class="fa-solid fa-arrow-down-long fa-xl"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm border-start border-danger border-4 p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">Pengeluaran Pelayanan Bulan Ini</span>
                    <h3 class="fw-bold text-danger my-1">Rp <?= number_format($keluar_bulan_ini, 0, ',', '.') ?></h3>
                    <span class="text-muted small">Operasional & Diakonia</span>
                </div>
                <div class="rounded-circle bg-danger-subtle p-3 text-danger">
                    <i class="fa-solid fa-arrow-up-long fa-xl"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Transparansi Jemaat -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-chart-column me-2 text-primary"></i>Tren Arus Kas Tahun <?= $currentYear ?></h5>
                <span class="badge bg-secondary">Tampilan Agregat Bulanan</span>
            </div>
            <div style="position: relative; height: 280px;">
                <canvas id="chartTransparansiBulanan"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-chart-pie me-2 text-info"></i>Alokasi Dana Pelayanan</h5>
            <div style="position: relative; height: 250px;">
                <canvas id="chartPieKeluarJemaat"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Agregat Penerimaan & Pengeluaran Kas -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3 text-success"><i class="fa-solid fa-circle-down me-2"></i>Ringkasan Penerimaan Kas (<?= $currentYear ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori Penerimaan</th>
                            <th class="text-end">Total (Rp)</th>
                            <th class="text-end">Kontribusi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($katMasukList)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data transaksi masuk</td></tr>
                        <?php else: ?>
                            <?php foreach ($katMasukList as $km): 
                                $persen = $total_masuk > 0 ? ($km['total'] / $total_masuk) * 100 : 0;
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
            <h5 class="fw-bold mb-3 text-danger"><i class="fa-solid fa-circle-up me-2"></i>Ringkasan Pengeluaran Pelayanan (<?= $currentYear ?>)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori Pelayanan</th>
                            <th class="text-end">Total (Rp)</th>
                            <th class="text-end">Proporsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($katKeluarList)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data transaksi keluar</td></tr>
                        <?php else: ?>
                            <?php foreach ($katKeluarList as $kk): 
                                $persen = $total_keluar > 0 ? ($kk['total'] / $total_keluar) * 100 : 0;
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
    // Bar Chart Bulanan
    const ctxBar = document.getElementById('chartTransparansiBulanan').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Penerimaan Kas',
                    data: <?= json_encode(array_values($monthlyMasuk)) ?>,
                    backgroundColor: 'rgba(25, 135, 84, 0.75)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Pengeluaran Pelayanan',
                    data: <?= json_encode(array_values($monthlyKeluar)) ?>,
                    backgroundColor: 'rgba(220, 53, 69, 0.75)',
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

    // Pie Chart Pengeluaran Kategori
    const ctxPie = document.getElementById('chartPieKeluarJemaat').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($katKeluarList, 'kategori')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($katKeluarList, 'total')) ?>,
                backgroundColor: ['#0d6efd', '#dc3545', '#ffc107', '#198754', '#0dcaf0', '#6c757d', '#6610f2']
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
