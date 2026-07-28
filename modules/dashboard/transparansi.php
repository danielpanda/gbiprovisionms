<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Public Dashboard Transparansi Kas</h3>
        <p class="text-muted small mb-0">Portal Informasi Keuangan Gereja untuk Jemaat</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-stat bg-white p-3 border-start border-success border-4">
            <span class="text-muted small text-uppercase">Total Saldo Kas Gereja</span>
            <h3 class="fw-bold text-success my-1">Rp 0</h3>
            <span class="text-muted small">Update Real-time</span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-stat bg-white p-3 border-start border-primary border-4">
            <span class="text-muted small text-uppercase">Status Akun Jemaat</span>
            <h3 class="fw-bold text-primary my-1"><?= htmlspecialchars($user['username']) ?></h3>
            <span class="badge bg-success">Terverifikasi</span>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3"><i class="fa-solid fa-hand-holding-heart text-primary me-2"></i>Transparansi Pengelolaan Kas</h5>
    <p class="text-muted mb-0">Transparansi kas gereja disajikan secara terbuka untuk mendukung akuntabilitas dan kepercayaan jemaat.</p>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
