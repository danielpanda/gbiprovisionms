<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara']);
$current_user = get_current_user_data();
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

$errors = [];

$kategori_masuk = [
    'Persembahan Minggu',
    'Perpuluhan',
    'Persembahan Kasih',
    'Donasi Pembangunan',
    'Penggalangan Dana',
    'Kas Masuk Lain-lain'
];

$kategori_keluar = [
    'Operasional Gereja',
    'Gaji & Honorarium',
    'Maintenance & Perbaikan',
    'Konsumsi & Acara',
    'Transport & Perjalanan',
    'Bantuan Sosial',
    'Kas Keluar Lain-lain'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_kas = trim($_POST['jenis_kas'] ?? $trx['jenis_kas']);
    $tanggal = trim($_POST['tanggal'] ?? $trx['tanggal']);
    $kategori = trim($_POST['kategori'] ?? $trx['kategori']);
    $kategori_custom = trim($_POST['kategori_custom'] ?? '');
    $jumlah = floatval($_POST['jumlah'] ?? $trx['jumlah']);
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($kategori === 'Lain-lain' && !empty($kategori_custom)) {
        $kategori = $kategori_custom;
    }

    if (!in_array($jenis_kas, ['Masuk', 'Keluar'])) {
        $errors[] = "Jenis kas tidak valid.";
    }
    if (empty($tanggal)) {
        $errors[] = "Tanggal transaksi wajib diisi.";
    }
    if (empty($kategori)) {
        $errors[] = "Kategori transaksi wajib diisi.";
    }
    if ($jumlah <= 0) {
        $errors[] = "Jumlah transaksi harus lebih besar dari 0.";
    }

    // Handle Optional File Upload replacement
    $bukti_lampiran = $trx['bukti_lampiran'];
    if (isset($_FILES['bukti_lampiran']) && $_FILES['bukti_lampiran']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['bukti_lampiran']['tmp_name'];
        $fileName = $_FILES['bukti_lampiran']['name'];
        $fileSize = $_FILES['bukti_lampiran']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $maxFileSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = "Format file bukti tidak valid. Hanya JPG, PNG, dan PDF yang diperbolehkan.";
        }
        if ($fileSize > $maxFileSize) {
            $errors[] = "Ukuran file bukti melebihi batas maksimal 2MB.";
        }

        if (empty($errors)) {
            $uploadDir = __DIR__ . '/../../uploads/bukti_transaksi/';
            $newFileName = 'bukti_' . date('Ymd_His') . '_' . uniqid() . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // Delete old file if exists
                if (!empty($trx['bukti_lampiran']) && file_exists($uploadDir . $trx['bukti_lampiran'])) {
                    @unlink($uploadDir . $trx['bukti_lampiran']);
                }
                $bukti_lampiran = $newFileName;
            } else {
                $errors[] = "Gagal mengunggah file bukti transaksi baru.";
            }
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Update Transaksi
            $stmtUpdate = $pdo->prepare("
                UPDATE transaksi 
                SET jenis_kas = ?, tanggal = ?, kategori = ?, jumlah = ?, bukti_lampiran = ?, keterangan = ?
                WHERE id = ?
            ");
            $stmtUpdate->execute([
                $jenis_kas,
                $tanggal,
                $kategori,
                $jumlah,
                $bukti_lampiran,
                $keterangan,
                $id
            ]);

            // Hapus entri jurnal lama
            $stmtDelJurnal = $pdo->prepare("DELETE FROM jurnal WHERE transaksi_id = ?");
            $stmtDelJurnal->execute([$id]);

            // Re-insert entri jurnal baru
            $stmtJurnal = $pdo->prepare("
                INSERT INTO jurnal (transaksi_id, tanggal, akun, debet, kredit, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            if ($jenis_kas === 'Masuk') {
                $stmtJurnal->execute([
                    $id,
                    $tanggal,
                    'Kas',
                    $jumlah,
                    0.00,
                    "Penerimaan Kas - " . $kategori . " (" . $trx['no_transaksi'] . ")"
                ]);
                $stmtJurnal->execute([
                    $id,
                    $tanggal,
                    $kategori,
                    0.00,
                    $jumlah,
                    "Pendapatan " . $kategori . " (" . $trx['no_transaksi'] . ")"
                ]);
            } else {
                $stmtJurnal->execute([
                    $id,
                    $tanggal,
                    $kategori,
                    $jumlah,
                    0.00,
                    "Pengeluaran " . $kategori . " (" . $trx['no_transaksi'] . ")"
                ]);
                $stmtJurnal->execute([
                    $id,
                    $tanggal,
                    'Kas',
                    0.00,
                    $jumlah,
                    "Pembayaran Kas - " . $kategori . " (" . $trx['no_transaksi'] . ")"
                ]);
            }

            $pdo->commit();

            set_flash_message('success', "Transaksi " . $trx['no_transaksi'] . " berhasil diperbarui dan jurnal disesuaikan.");
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Gagal meng-update transaksi: " . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Transaksi Kas</h3>
        <p class="text-muted small mb-0">Ubah rincian transaksi <?= htmlspecialchars($trx['no_transaksi']) ?></p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary btn-sm fw-semibold">
        <i class="fa-solid fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">No Transaksi (Locked)</label>
                    <input type="text" class="form-control font-monospace fw-bold bg-light" value="<?= htmlspecialchars($trx['no_transaksi']) ?>" readonly>
                </div>

                <div class="col-md-6">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($_POST['tanggal'] ?? $trx['tanggal']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jenis Kas <span class="text-danger">*</span></label>
                    <div class="d-flex gap-4 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_kas" id="jenisMasuk" value="Masuk" <?= ($_POST['jenis_kas'] ?? $trx['jenis_kas']) === 'Masuk' ? 'checked' : '' ?> onchange="toggleKategoriOptions()">
                            <label class="form-check-label fw-bold text-success" for="jenisMasuk">
                                <i class="fa-solid fa-arrow-down-long me-1"></i>Kas Masuk
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_kas" id="jenisKeluar" value="Keluar" <?= ($_POST['jenis_kas'] ?? $trx['jenis_kas']) === 'Keluar' ? 'checked' : '' ?> onchange="toggleKategoriOptions()">
                            <label class="form-check-label fw-bold text-danger" for="jenisKeluar">
                                <i class="fa-solid fa-arrow-up-long me-1"></i>Kas Keluar
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label fw-semibold">Kategori / Pos Akun <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategoriSelect" class="form-select" required onchange="checkCustomKategori()">
                    </select>
                    <input type="text" name="kategori_custom" id="kategoriCustom" class="form-control mt-2 d-none" placeholder="Ketik kategori kustom...">
                </div>

                <div class="col-md-6">
                    <label for="jumlah" class="form-label fw-semibold">Jumlah (Rp) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold">Rp</span>
                        <input type="number" step="0.01" min="1" name="jumlah" id="jumlah" class="form-control" value="<?= htmlspecialchars($_POST['jumlah'] ?? $trx['jumlah']) ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="bukti_lampiran" class="form-label fw-semibold">Ganti Bukti Transaksi (Opsional)</label>
                    <input type="file" name="bukti_lampiran" id="bukti_lampiran" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <?php if (!empty($trx['bukti_lampiran'])): ?>
                        <div class="form-text text-success">
                            <i class="fa-solid fa-circle-check me-1"></i>File saat ini: <?= htmlspecialchars($trx['bukti_lampiran']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-12">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan Transaksi</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3"><?= htmlspecialchars($_POST['keterangan'] ?? $trx['keterangan']) ?></textarea>
                </div>

                <div class="col-12 text-end mt-4">
                    <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const kategoriMasuk = <?= json_encode($kategori_masuk) ?>;
const kategoriKeluar = <?= json_encode($kategori_keluar) ?>;
const currentKategori = <?= json_encode($_POST['kategori'] ?? $trx['kategori']) ?>;

function toggleKategoriOptions() {
    const isMasuk = document.getElementById('jenisMasuk').checked;
    const select = document.getElementById('kategoriSelect');
    const options = isMasuk ? kategoriMasuk : kategoriKeluar;
    
    select.innerHTML = '<option value="">-- Pilih Kategori --</option>';
    let matched = false;
    options.forEach(opt => {
        const isSel = (opt === currentKategori) ? 'selected' : '';
        if (isSel) matched = true;
        select.innerHTML += `<option value="${opt}" ${isSel}>${opt}</option>`;
    });

    if (!matched && currentKategori) {
        select.innerHTML += `<option value="${currentKategori}" selected>${currentKategori}</option>`;
    }
    
    select.innerHTML += '<option value="Lain-lain">-- Kategori Lainnya (Custom) --</option>';
    checkCustomKategori();
}

function checkCustomKategori() {
    const select = document.getElementById('kategoriSelect');
    const customInput = document.getElementById('kategoriCustom');
    if (select.value === 'Lain-lain') {
        customInput.classList.remove('d-none');
        customInput.required = true;
    } else {
        customInput.classList.add('d-none');
        customInput.required = false;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    toggleKategoriOptions();
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
