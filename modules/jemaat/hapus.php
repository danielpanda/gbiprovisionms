<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Sekretaris']);

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("DELETE FROM jemaat WHERE id = ?");
        $stmt->execute([$id]);

        set_flash_message('success', 'Data jemaat telah berhasil dihapus.');
    } catch (Exception $e) {
        set_flash_message('danger', 'Gagal menghapus data jemaat: ' . $e->getMessage());
    }
}

header('Location: index.php');
exit;
