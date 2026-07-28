<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();

$pdo = get_db_connection();
$stmt = $pdo->prepare("SELECT * FROM inbox WHERE user_id_target = ? OR role_target = ? ORDER BY id DESC");
$stmt->execute([$user['id'], $user['role']]);
$messages = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-envelope text-primary me-2"></i>Notifikasi Inbox Internal</h3>
        <p class="text-muted small mb-0">Pemberitahuan aktivitas, pengajuan, dan approval sistem</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="list-group list-group-flush">
        <?php if (empty($messages)): ?>
            <div class="p-4 text-center text-muted">Belum ada notifikasi pesan masuk.</div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <a href="baca.php?id=<?= $msg['id'] ?>" class="list-group-item list-group-item-action p-3 <?= $msg['is_read'] ? 'bg-white' : 'bg-light border-start border-primary border-4' ?>">
                    <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 fw-bold text-dark">
                            <?php if (!$msg['is_read']): ?>
                                <span class="badge bg-primary me-2">Baru</span>
                            <?php endif; ?>
                            <?= htmlspecialchars($msg['judul']) ?>
                        </h6>
                        <small class="text-muted"><i class="fa-regular fa-clock me-1"></i><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></small>
                    </div>
                    <p class="mb-1 text-secondary small"><?= htmlspecialchars($msg['pesan']) ?></p>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
