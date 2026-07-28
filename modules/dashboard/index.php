<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Executive</h3>
        <p class="text-muted small mb-0">Selamat Datang, <?= htmlspecialchars($user['username']) ?> (<?= htmlspecialchars($user['role']) ?>)</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat bg-white p-3 border-start border-primary border-4">
            <span class="text-muted small text-uppercase">Kas Gereja (Saldo Real-time)</span>
            <h3 class="fw-bold text-primary my-1">Rp 0</h3>
            <span class="text-success small"><i class="fa-solid fa-arrow-up me-1"></i>Pemasukan Periode Ini</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-white p-3 border-start border-success border-4">
            <span class="text-muted small text-uppercase">Pengajuan Pending</span>
            <h3 class="fw-bold text-success my-1">0</h3>
            <span class="text-muted small">Memerlukan Approval</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat bg-white p-3 border-start border-info border-4">
            <span class="text-muted small text-uppercase">Jumlah Jemaat Terdaftar</span>
            <h3 class="fw-bold text-info my-1">1</h3>
            <span class="text-muted small">Jemaat Aktif</span>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>Status Inisialisasi Modul</h5>
    <p class="text-muted mb-0">Phase 1 Foundation & System Auth berhasil dikonfigurasi. Sistem siap dikembangkan untuk modul data jemaat, pengajuan anggaran, transaksi kas, dan transparansi.</p>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
