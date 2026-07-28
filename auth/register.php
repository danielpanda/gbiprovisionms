<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

start_session_safe();

if (is_logged_in()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik'] ?? '');
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($nik) || empty($nama_lengkap) || empty($username) || empty($password)) {
        $error = 'NIK, Nama Lengkap, Username, dan Password wajib diisi!';
    } elseif (strlen($nik) < 10) {
        $error = 'NIK minimal 10 digit!';
    } else {
        try {
            $pdo = get_db_connection();

            // Cek keunikan NIK
            $stmtNik = $pdo->prepare("SELECT id FROM jemaat WHERE nik = ?");
            $stmtNik->execute([$nik]);
            if ($stmtNik->fetch()) {
                $error = 'NIK sudah terdaftar dalam sistem!';
            } else {
                // Cek keunikan Username
                $stmtUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                $stmtUser->execute([$username]);
                if ($stmtUser->fetch()) {
                    $error = 'Username sudah digunakan!';
                } else {
                    $pdo->beginTransaction();

                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmtInsUser = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'Jemaat')");
                    $stmtInsUser->execute([$username, $hashedPassword]);
                    $newUserId = $pdo->lastInsertId();

                    $stmtInsJemaat = $pdo->prepare("INSERT INTO jemaat (nik, nama_lengkap, no_telepon, alamat, status_jemaat, user_id) VALUES (?, ?, ?, ?, 'Aktif', ?)");
                    $stmtInsJemaat->execute([$nik, $nama_lengkap, $no_telepon, $alamat, $newUserId]);

                    $pdo->commit();

                    set_flash_message('success', 'Registrasi akun Jemaat berhasil! Silakan login.');
                    header('Location: login.php');
                    exit;
                }
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Jemaat - GBI Provision MS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .card-register {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            background: #ffffff;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card card-register p-4">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-id-card fa-3x text-primary mb-2"></i>
                    <h4 class="fw-bold text-dark mb-1">Registrasi Akun Jemaat</h4>
                    <p class="text-muted small">Lengkapi data diri Anda untuk mengakses transparansi kas gereja</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">NIK (Nomor Induk Kependudukan)</label>
                            <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" required autofocus>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Sesuai KTP" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">No. Telepon / WA</label>
                            <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <input type="text" name="alamat" class="form-control" placeholder="Alamat rumah">
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Username Akun</label>
                            <input type="text" name="username" class="form-control" placeholder="Username login" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">Daftar Akun Jemaat</button>
                </form>

                <div class="text-center mt-2 border-top pt-3">
                    <span class="text-muted small">Sudah punya akun? </span>
                    <a href="login.php" class="text-decoration-none fw-semibold">Login Masuk</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
