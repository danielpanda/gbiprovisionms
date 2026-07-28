<?php
$user = get_current_user_data();
$role = $user['role'] ?? '';
$page = $_SERVER['PHP_SELF'];
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <h5 class="m-0 font-weight-bold text-white"><i class="fa-solid fa-church me-2"></i>GBI Provision</h5>
        <small class="text-white-50">Management System</small>
    </div>

    <div class="px-3 py-2 border-bottom border-secondary mb-2">
        <div class="d-flex align-items-center">
            <div class="avatar bg-primary text-white rounded-circle p-2 me-2 text-center" style="width: 35px; height: 35px; line-height: 18px;">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="text-truncate">
                <span class="d-block text-white fw-semibold small"><?= htmlspecialchars($user['username']) ?></span>
                <span class="badge bg-info badge-role"><?= htmlspecialchars($role) ?></span>
            </div>
        </div>
    </div>

    <ul class="list-unstyled components">
        <li class="<?= (strpos($page, 'dashboard') !== false) ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>modules/dashboard/index.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
        </li>

        <?php if ($role === 'Gembala'): ?>
            <li class="<?= (strpos($page, 'anggaran') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/anggaran/index.php"><i class="fa-solid fa-file-signature me-2"></i>Peninjauan Anggaran</a>
            </li>
            <li class="<?= (strpos($page, 'transaksi') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/transaksi/index.php"><i class="fa-solid fa-money-bill-wave me-2"></i>Transaksi Kas</a>
            </li>
            <li class="<?= (strpos($page, 'jurnal') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/jurnal/index.php"><i class="fa-solid fa-book-journal-whills me-2"></i>Jurnal Umum</a>
            </li>
            <li class="<?= (strpos($page, 'buku_besar') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/buku_besar/index.php"><i class="fa-solid fa-book me-2"></i>Buku Besar</a>
            </li>
            <li class="<?= (strpos($page, 'feedback') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/feedback/index.php"><i class="fa-solid fa-comments me-2"></i>Masukan Pelayanan</a>
            </li>
        <?php elseif ($role === 'Bendahara'): ?>
            <li class="<?= (strpos($page, 'anggaran') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/anggaran/index.php"><i class="fa-solid fa-calculator me-2"></i>Perencanaan Anggaran</a>
            </li>
            <li class="<?= (strpos($page, 'transaksi') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/transaksi/index.php"><i class="fa-solid fa-cash-register me-2"></i>Input Transaksi Kas</a>
            </li>
            <li class="<?= (strpos($page, 'jurnal') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/jurnal/index.php"><i class="fa-solid fa-book-journal-whills me-2"></i>Jurnal Umum</a>
            </li>
            <li class="<?= (strpos($page, 'buku_besar') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/buku_besar/index.php"><i class="fa-solid fa-book me-2"></i>Buku Besar</a>
            </li>
            <li class="<?= (strpos($page, 'proposal') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/proposal/index.php"><i class="fa-solid fa-folder-open me-2"></i>Proposal Kegiatan</a>
            </li>
            <li class="<?= (strpos($page, 'feedback') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/feedback/index.php"><i class="fa-solid fa-comments me-2"></i>Feedback Pelayanan</a>
            </li>
        <?php elseif ($role === 'Sekretaris'): ?>
            <li class="<?= (strpos($page, 'jemaat') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/jemaat/index.php"><i class="fa-solid fa-users me-2"></i>Master Data Jemaat</a>
            </li>
            <li class="<?= (strpos($page, 'proposal') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/proposal/index.php"><i class="fa-solid fa-file-lines me-2"></i>Proposal Kegiatan</a>
            </li>
            <li class="<?= (strpos($page, 'feedback') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/feedback/index.php"><i class="fa-solid fa-comments me-2"></i>Feedback Pelayanan</a>
            </li>
        <?php elseif ($role === 'Jemaat'): ?>
            <li class="<?= (strpos($page, 'transparansi') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/dashboard/transparansi.php"><i class="fa-solid fa-eye me-2"></i>Transparansi Kas</a>
            </li>
            <li class="<?= (strpos($page, 'feedback') !== false) ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>modules/feedback/index.php"><i class="fa-solid fa-comment-dots me-2"></i>Feedback Pelayanan</a>
            </li>
        <?php endif; ?>

        <li class="<?= (strpos($page, 'inbox') !== false) ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>modules/inbox/index.php"><i class="fa-solid fa-envelope me-2"></i>Notifikasi Inbox</a>
        </li>

        <li class="mt-4 border-top border-secondary pt-2">
            <a href="<?= BASE_URL ?>auth/logout.php" class="text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
        </li>
    </ul>
</nav>
