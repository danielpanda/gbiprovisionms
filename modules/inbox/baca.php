<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

require_login();
$user = get_current_user_data();

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT * FROM inbox WHERE id = ? AND (user_id_target = ? OR role_target = ?) LIMIT 1");
        $stmt->execute([$id, $user['id'], $user['role']]);
        $msg = $stmt->fetch();

        if ($msg) {
            // Tandai sudah dibaca
            $stmtMark = $pdo->prepare("UPDATE inbox SET is_read = 1 WHERE id = ?");
            $stmtMark->execute([$id]);

            if (!empty($msg['link_referensi'])) {
                header('Location: ' . BASE_URL . $msg['link_referensi']);
                exit;
            }
        }
    } catch (Exception $e) {
        // Fallback jika error
    }
}

header('Location: index.php');
exit;
