<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara']);

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash_message('danger', 'ID Pos Anggaran tidak valid!');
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

if ($anggaran['status_approval'] === 'Approved') {
    set_flash_message('warning', 'Pos anggaran yang sudah disetujui tidak dapat dihapus!');
    header('Location: index.php?tahun=' . $anggaran['tahun']);
    exit;
}

try {
    $stmtDel = $pdo->prepare("DELETE FROM anggaran WHERE id = ?");
    $stmtDel->execute([$id]);

    set_flash_message('success', 'Pos anggaran \'' . $anggaran['nama_pos'] . '\' berhasil dihapus.');
} catch (Exception $e) {
    set_flash_message('danger', 'Gagal menghapus pos anggaran: ' . $e->getMessage());
}

header('Location: index.php?tahun=' . $anggaran['tahun']);
exit;
