<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();
$role = $user['role'];

if ($role !== 'Gembala' && $role !== 'Bendahara') {
    die("Akses ditolak. Fitur ini khusus untuk Gembala dan Bendahara.");
}

$pdo = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedback_id = isset($_POST['feedback_id']) ? (int)$_POST['feedback_id'] : 0;
    $tanggapan_internal = trim($_POST['tanggapan_internal'] ?? '');

    if ($feedback_id > 0 && !empty($tanggapan_internal)) {
        // Ambil data feedback
        $stmtFb = $pdo->prepare("
            SELECT f.*, j.user_id AS jemaat_user_id 
            FROM feedback f 
            LEFT JOIN jemaat j ON f.jemaat_id = j.id 
            WHERE f.id = :id
        ");
        $stmtFb->execute(['id' => $feedback_id]);
        $fb = $stmtFb->fetch();

        if ($fb) {
            // Update feedback
            $stmtUpd = $pdo->prepare("
                UPDATE feedback 
                SET tanggapan_internal = :tanggapan,
                    responded_by = :uid,
                    responded_at = NOW(),
                    status_tanggapan = 'Responded'
                WHERE id = :id
            ");
            $stmtUpd->execute([
                'tanggapan' => $tanggapan_internal,
                'uid' => $user['id'],
                'id' => $feedback_id
            ]);

            // Kirim notifikasi ke Jemaat jika terhubung dengan user_id
            if (!empty($fb['jemaat_user_id'])) {
                $stmtInbox = $pdo->prepare("
                    INSERT INTO inbox (user_id_target, judul, pesan, link_referensi)
                    VALUES (:uid, 'Tanggapan Atas Feedback Anda', :pesan, 'modules/feedback/index.php')
                ");
                $msgNotification = "Masukan Anda telah ditanggapi oleh " . htmlspecialchars($user['username']) . " (" . htmlspecialchars($role) . "): \"" . mb_strimwidth($tanggapan_internal, 0, 80, "...") . "\"";
                $stmtInbox->execute([
                    'uid' => $fb['jemaat_user_id'],
                    'pesan' => $msgNotification
                ]);
            }

            $_SESSION['flash_message'] = 'Tanggapan berhasil disimpan dan dikirimkan.';
        }
    }
}

header('Location: index.php');
exit();
