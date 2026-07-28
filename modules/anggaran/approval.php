<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Gembala']);
$current_user = get_current_user_data();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
$action = trim($_POST['action'] ?? '');
$catatan_revisi = trim($_POST['catatan_revisi'] ?? '');

if ($id <= 0 || !in_array($action, ['approve', 'reject'])) {
    set_flash_message('danger', 'Permintaan approval tidak valid!');
    header('Location: index.php');
    exit;
}

if ($action === 'reject' && empty($catatan_revisi)) {
    set_flash_message('danger', 'Catatan revisi wajib diisi jika Anda menolak pos anggaran!');
    header('Location: index.php');
    exit;
}

$pdo = get_db_connection();

$stmt = $pdo->prepare("SELECT * FROM anggaran WHERE id = ?");
$stmt->execute([$id]);
$anggaran = $stmt->fetch();

if (!$anggaran) {
    set_flash_message('danger', 'Data pos anggaran tidak ditemukan!');
    header('Location: index.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $new_status = ($action === 'approve') ? 'Approved' : 'Rejected';

    $stmtUpdate = $pdo->prepare("UPDATE anggaran SET status_approval = ?, catatan_revisi = ?, approved_by = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmtUpdate->execute([$new_status, $catatan_revisi, $current_user['id'], $id]);

    // Kirim notifikasi ke Bendahara (user pengusul atau role Bendahara)
    $status_label = ($action === 'approve') ? 'DISETUJUI (Approved)' : 'DITOLAK / DIBERI REVISI (Rejected)';
    $pesan = "Gembala telah memperbarui status pos anggaran '" . $anggaran['nama_pos'] . "' (Tahun " . $anggaran['tahun'] . ") menjadi " . $status_label . ".";
    if (!empty($catatan_revisi)) {
        $pesan .= " Catatan Gembala: \"" . $catatan_revisi . "\"";
    }

    $target_user_id = $anggaran['created_by'];
    if ($target_user_id) {
        $stmtInbox = $pdo->prepare("INSERT INTO inbox (user_id_target, role_target, judul, pesan, link_referensi, is_read) VALUES (?, 'Bendahara', 'Status Approval Anggaran', ?, 'modules/anggaran/index.php', 0)");
        $stmtInbox->execute([$target_user_id, $pesan]);
    } else {
        $stmtInbox = $pdo->prepare("INSERT INTO inbox (role_target, judul, pesan, link_referensi, is_read) VALUES ('Bendahara', 'Status Approval Anggaran', ?, 'modules/anggaran/index.php', 0)");
        $stmtInbox->execute([$pesan]);
    }

    $pdo->commit();

    set_flash_message('success', 'Status pos anggaran \'' . $anggaran['nama_pos'] . '\' berhasil diperbarui menjadi ' . $new_status . '!');
    header('Location: index.php?tahun=' . $anggaran['tahun']);
    exit;
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash_message('danger', 'Gagal memproses approval: ' . $e->getMessage());
    header('Location: index.php?tahun=' . $anggaran['tahun']);
    exit;
}
