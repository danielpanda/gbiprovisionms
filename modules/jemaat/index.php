<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Sekretaris', 'Gembala']);
$current_user = get_current_user_data();

$search = trim($_GET['search'] ?? '');
$status_filter = trim($_GET['status'] ?? '');

$pdo = get_db_connection();

$query = "SELECT j.*, u.username FROM jemaat j LEFT JOIN users u ON j.user_id = u.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (j.nama_lengkap LIKE ? OR j.nik LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($status_filter)) {
    $query .= " AND j.status_jemaat = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY j.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$jemaat_list = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-users text-primary me-2"></i>Master Data Jemaat</h3>
        <p class="text-muted small mb-0">Pengelolaan database anggota jemaat gereja</p>
    </div>
    <?php if ($current_user['role'] === 'Sekretaris'): ?>
        <a href="tambah.php" class="btn btn-primary fw-semibold"><i class="fa-solid fa-user-plus me-1"></i>Tambah Jemaat</a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan Nama atau NIK..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="Aktif" <?= $status_filter === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Non-Aktif" <?= $status_filter === 'Non-Aktif' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Akun User</th>
                    <?php if ($current_user['role'] === 'Sekretaris'): ?>
                        <th class="text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jemaat_list)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Data jemaat tidak ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($jemaat_list as $idx => $j): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($j['nik']) ?></td>
                            <td><?= htmlspecialchars($j['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($j['no_telepon'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($j['alamat'] ?: '-') ?></td>
                            <td>
                                <span class="badge bg-<?= $j['status_jemaat'] === 'Aktif' ? 'success' : 'secondary' ?>">
                                    <?= htmlspecialchars($j['status_jemaat']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($j['username'])): ?>
                                    <span class="badge bg-info text-dark"><i class="fa-solid fa-user-check me-1"></i><?= htmlspecialchars($j['username']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">Belum Ada Akun</span>
                                <?php endif; ?>
                            </td>
                            <?php if ($current_user['role'] === 'Sekretaris'): ?>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-warning me-1" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="hapus.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
