<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();
$pdo = get_db_connection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi_masukan = trim($_POST['isi_masukan'] ?? '');

    if (empty($isi_masukan)) {
        $error = 'Isi masukan tidak boleh kosong.';
    } else {
        // Cari jemaat_id jika user terhubung dengan master data jemaat
        $stmtJ = $pdo->prepare("SELECT id FROM jemaat WHERE user_id = :uid LIMIT 1");
        $stmtJ->execute(['uid' => $user['id']]);
        $jemaat = $stmtJ->fetch();
        $jemaat_id = $jemaat ? $jemaat['id'] : null;

        // Insert feedback
        $stmtIns = $pdo->prepare("
            INSERT INTO feedback (jemaat_id, isi_masukan, tanggal, status_tanggapan)
            VALUES (:jemaat_id, :isi_masukan, NOW(), 'Pending')
        ");
        $stmtIns->execute([
            'jemaat_id' => $jemaat_id,
            'isi_masukan' => $isi_masukan
        ]);
        $feedback_id = $pdo->lastInsertId();

        // Notifikasi inbox ke Bendahara & Gembala
        $stmtInbox = $pdo->prepare("
            INSERT INTO inbox (role_target, judul, pesan, link_referensi)
            VALUES (:role_target, :judul, :pesan, :link)
        ");
        
        $msg = "Masukan pelayanan keuangan baru dari " . htmlspecialchars($user['username']) . ": \"" . mb_strimwidth($isi_masukan, 0, 60, "...") . "\"";
        $link = "modules/feedback/index.php";

        $stmtInbox->execute([
            'role_target' => 'Bendahara',
            'judul' => 'Feedback Keuangan Baru',
            'pesan' => $msg,
            'link' => $link
        ]);

        $stmtInbox->execute([
            'role_target' => 'Gembala',
            'judul' => 'Feedback Keuangan Baru',
            'pesan' => $msg,
            'link' => $link
        ]);

        $_SESSION['flash_message'] = 'Masukan Anda berhasil dikirim. Terima kasih atas masukan pelayanan keuangan yang Anda berikan!';
        header('Location: index.php');
        exit();
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0"><i class="fa-solid fa-comment-dots text-primary me-2"></i>Kirim Feedback Pelayanan Keuangan</h4>
                <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
            </div>
            <p class="text-muted small">Suara dan masukan Anda sangat berharga bagi transparansi dan perbaikan pengelolaan kas gereja kita.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-bold">Isi Masukan / Saran / Pertanyaan</label>
                    <textarea name="isi_masukan" rows="5" class="form-control" placeholder="Tuliskan masukan atau masukan konstruktif Anda seputar pelayanan keuangan gereja..." required></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="fa-solid fa-paper-plane me-1"></i>Kirim Masukan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
