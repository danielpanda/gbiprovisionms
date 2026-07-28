<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

check_role(['Bendahara']);
$current_user = get_current_user_data();
$pdo = get_db_connection();

$errors = [];

// Predetermined categories for Kas Masuk & Kas Keluar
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
    $jenis_kas = trim($_POST['jenis_kas'] ?? 'Masuk');
    $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
    $kategori = trim($_POST['kategori'] ?? '');
    $kategori_custom = trim($_POST['kategori_custom'] ?? '');
    $jumlah = floatval($_POST['jumlah'] ?? 0);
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

    // Handle File Upload Bukti Transaksi
    $bukti_lampiran = null;
    if (isset($_FILES['bukti_lampiran']) && $_FILES['bukti_lampiran']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['bukti_lampiran']['tmp_name'];
        $fileName = $_FILES['bukti_lampiran']['name'];
        $fileSize = $_FILES['bukti_lampiran']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $maxFileSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = "Format file bukti tidak valid. Hanya file JPG, PNG, dan PDF yang diperbolehkan.";
        }
        if ($fileSize > $maxFileSize) {
            $errors[] = "Ukuran file bukti melebihi batas maksimal 2MB.";
        }

        if (empty($errors)) {
            $uploadDir = __DIR__ . '/../../uploads/bukti_transaksi/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = 'bukti_' . date('Ymd_His') . '_' . uniqid() . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $bukti_lampiran = $newFileName;
            } else {
                $errors[] = "Gagal mengunggah file bukti transaksi.";
            }
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Generate No Transaksi: TRX-YYYYMMDD-XXXX
            $datePrefix = date('Ymd', strtotime($tanggal));
            $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM transaksi WHERE DATE(created_at) = CURDATE()");
            $stmtCount->execute();
            $dailyCount = $stmtCount->fetchColumn() + 1;
            $no_transaksi = sprintf("TRX-%s-%04d", $datePrefix, $dailyCount);

            // Double check uniqueness
            $stmtCheckNo = $pdo->prepare("SELECT COUNT(*) FROM transaksi WHERE no_transaksi = ?");
            $stmtCheckNo->execute([$no_transaksi]);
            if ($stmtCheckNo->fetchColumn() > 0) {
                $no_transaksi = sprintf("TRX-%s-%04d", $datePrefix, $dailyCount + rand(10, 99));
            }

            // Insert Transaksi
            $stmtTrx = $pdo->prepare("
                INSERT INTO transaksi (no_transaksi, tanggal, jenis_kas, kategori, jumlah, bukti_lampiran, keterangan, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtTrx->execute([
                $no_transaksi,
                $tanggal,
                $jenis_kas,
                $kategori,
                $jumlah,
                $bukti_lampiran,
                $keterangan,
                $current_user['id']
            ]);
            $transaksi_id = $pdo->lastInsertId();

            // Semi-Automatic Double Entry Journal Generator
            // Kas Masuk: Debet Kas, Kredit [Kategori]
            // Kas Keluar: Debet [Kategori], Kredit Kas
            $stmtJurnal = $pdo->prepare("
                INSERT INTO jurnal (transaksi_id, tanggal, akun, debet, kredit, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            if ($jenis_kas === 'Masuk') {
                // Line 1: Debet Kas
                $stmtJurnal->execute([
                    $transaksi_id,
                    $tanggal,
                    'Kas',
                    $jumlah,
                    0.00,
                    "Penerimaan Kas - " . $kategori . " (" . $no_transaksi . ")"
                ]);
                // Line 2: Kredit Kategori
                $stmtJurnal->execute([
                    $transaksi_id,
                    $tanggal,
                    $kategori,
                    0.00,
                    $jumlah,
                    "Pendapatan " . $kategori . " (" . $no_transaksi . ")"
                ]);
            } else {
                // Line 1: Debet Kategori
                $stmtJurnal->execute([
                    $transaksi_id,
                    $tanggal,
                    $kategori,
                    $jumlah,
                    0.00,
                    "Pengeluaran " . $kategori . " (" . $no_transaksi . ")"
                ]);
                // Line 2: Kredit Kas
                $stmtJurnal->execute([
                    $transaksi_id,
                    $tanggal,
                    'Kas',
                    0.00,
                    $jumlah,
                    "Pembayaran Kas - " . $kategori . " (" . $no_transaksi . ")"
                ]);
            }

            // Send Inbox Notification to Gembala
            $stmtInbox = $pdo->prepare("
                INSERT INTO inbox (role_target, judul, pesan, link_referensi)
                VALUES ('Gembala', ?, ?, ?)
            ");
            $judulNotif = "Transaksi Kas " . $jenis_kas . " Baru (" . $no_transaksi . ")";
            $pesanNotif = sprintf(
                "Transaksi Kas %s sebesar Rp %s untuk kategori '%s' telah dicatat oleh Bendahara (%s).",
                $jenis_kas,
                number_format($jumlah, 0, ',', '.'),
                $kategori,
                $current_user['username']
            );
            $stmtInbox->execute([
                $judulNotif,
                $pesanNotif,
                'modules/transaksi/index.php'
            ]);

            $pdo->commit();

            set_flash_message('success', "Transaksi kas " . $no_transaksi . " berhasil dicatat dan entri jurnal ter-generate otomatis.");
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Gagal menyimpan transaksi: " . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-plus-circle me-2 text-primary"></i>Catat Transaksi Kas</h3>
        <p class="text-muted small mb-0">Input penerimaan atau pengeluaran kas dengan otomatisasi entri jurnal umum</p>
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
                    <label class="form-label fw-semibold">Jenis Kas <span class="text-danger">*</span></label>
                    <div class="d-flex gap-4 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_kas" id="jenisMasuk" value="Masuk" <?= ($_POST['jenis_kas'] ?? 'Masuk') === 'Masuk' ? 'checked' : '' ?> onchange="toggleKategoriOptions()">
                            <label class="form-check-label fw-bold text-success" for="jenisMasuk">
                                <i class="fa-solid fa-arrow-down-long me-1"></i>Kas Masuk (Penerimaan)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis_kas" id="jenisKeluar" value="Keluar" <?= ($_POST['jenis_kas'] ?? '') === 'Keluar' ? 'checked' : '' ?> onchange="toggleKategoriOptions()">
                            <label class="form-check-label fw-bold text-danger" for="jenisKeluar">
                                <i class="fa-solid fa-arrow-up-long me-1"></i>Kas Keluar (Pengeluaran)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="kategori" class="form-label fw-semibold">Kategori / Pos Akun <span class="text-danger">*</span></label>
                    <select name="kategori" id="kategoriSelect" class="form-select" required onchange="checkCustomKategori()">
                        <!-- Dynamic options based on radio selection -->
                    </select>
                    <input type="text" name="kategori_custom" id="kategoriCustom" class="form-control mt-2 d-none" placeholder="Ketik kategori kustom jika 'Lain-lain'...">
                </div>

                <div class="col-md-6">
                    <label for="jumlah" class="form-label fw-semibold">Jumlah (Rp) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold">Rp</span>
                        <input type="number" step="0.01" min="1" name="jumlah" id="jumlah" class="form-control" placeholder="0" value="<?= htmlspecialchars($_POST['jumlah'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="col-md-12">
                    <label for="bukti_lampiran" class="form-label fw-semibold">Upload Bukti Transaksi (Fisik / Struk / Transfer)</label>
                    <input type="file" name="bukti_lampiran" id="bukti_lampiran" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    <div class="form-text">Format yang didukung: JPG, PNG, PDF (Maksimal 2MB). Opsional namun sangat disarankan untuk akuntabilitas.</div>
                </div>

                <div class="col-md-12">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan / Catatan Transaksi</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Masukkan rincian keterangan transaksi..."><?= htmlspecialchars($_POST['keterangan'] ?? '') ?></textarea>
                </div>

                <div class="col-12 text-end mt-4">
                    <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Transaksi & Jurnal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const kategoriMasuk = <?= json_encode($kategori_masuk) ?>;
const kategoriKeluar = <?= json_encode($kategori_keluar) ?>;
const selectedKategori = <?= json_encode($_POST['kategori'] ?? '') ?>;

function toggleKategoriOptions() {
    const isMasuk = document.getElementById('jenisMasuk').checked;
    const select = document.getElementById('kategoriSelect');
    const options = isMasuk ? kategoriMasuk : kategoriKeluar;
    
    select.innerHTML = '<option value="">-- Pilih Kategori --</option>';
    options.forEach(opt => {
        const isSel = (opt === selectedKategori) ? 'selected' : '';
        select.innerHTML += `<option value="${opt}" ${isSel}>${opt}</option>`;
    });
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
