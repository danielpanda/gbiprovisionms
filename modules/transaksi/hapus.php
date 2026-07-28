<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara']);
$pdo = get_db_connection();

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ?");
$stmt->execute([$id]);
$trx = $stmt->fetch();

if (!$trx) {
    set_flash_message('danger', "Data transaksi tidak ditemukan.");
    header('Location: index.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // Hapus entri jurnal terkait
    $stmtDelJurnal = $pdo->prepare("DELETE FROM jurnal WHERE transaksi_id = ?");
    $stmtDelJurnal->execute([$id]);

    // Hapus transaksi
    $stmtDelTrx = $pdo->prepare("DELETE FROM transaksi WHERE id = ?");
    $stmtDelTrx->execute([$id]);

    $pdo->commit();

    // Hapus file bukti lampiran fisik jika ada
    if (!empty($trx['bukti_lampiran'])) {
        $filePath = __DIR__ . '/../../uploads/bukti_transaksi/' . $trx['bukti_lampiran'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    set_flash_message('success', "Transaksi " . $trx['no_transaksi'] . " beserta entri jurnal terkait berhasil dihapus.");
} catch (Exception $e) {
    $pdo->rollBack();
    set_flash_message('danger', "Gagal menghapus transaksi: " . $e->getMessage());
}

header('Location: index.php');
exit;
