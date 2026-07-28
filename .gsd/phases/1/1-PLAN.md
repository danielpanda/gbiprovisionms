---
phase: 1
plan: 1
wave: 1
---

# Plan 1.1: Database Architecture & Core Configuration

## Objective
Membangun DDL skema database MySQL lengkap (8 tabel core), seeder akun pengujian 4 role, helper koneksi PDO database, dan middleware session/auth guard.

## Context
- `.gsd/SPEC.md`
- `.gsd/REQUIREMENTS.md`
- `.gsd/DECISIONS.md`
- `.gsd/ARCHITECTURE.md`

## Tasks

<task type="auto">
  <name>Buat Skema Database (database/schema.sql) dan Data Seeder (database/seeder.sql)</name>
  <files>database/schema.sql, database/seeder.sql</files>
  <action>
    Buat skema SQL DDL lengkap untuk 8 tabel:
    1. `users` (id INT PK AUTO_INCREMENT, username VARCHAR(50) UNIQUE, password VARCHAR(255), role ENUM('Gembala', 'Bendahara', 'Sekretaris', 'Jemaat'), created_at DATETIME)
    2. `jemaat` (id INT PK AUTO_INCREMENT, nik VARCHAR(20) UNIQUE, nama_lengkap VARCHAR(100), no_telepon VARCHAR(20), alamat TEXT, status_jemaat VARCHAR(30), user_id INT NULL FK to users(id), created_at DATETIME)
    3. `anggaran` (id INT PK AUTO_INCREMENT, tahun INT, nama_pos VARCHAR(100), jumlah_anggaran DECIMAL(15,2), keterangan TEXT, status_approval ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending', catatan_revisi TEXT, created_by INT, approved_by INT, updated_at DATETIME)
    4. `transaksi` (id INT PK AUTO_INCREMENT, no_transaksi VARCHAR(50) UNIQUE, tanggal DATE, jenis_kas ENUM('Masuk', 'Keluar'), kategori VARCHAR(50), jumlah DECIMAL(15,2), bukti_lampiran VARCHAR(255), keterangan TEXT, created_by INT, created_at DATETIME)
    5. `proposal_kegiatan` (id INT PK AUTO_INCREMENT, judul_kegiatan VARCHAR(150), tanggal_pelaksanaan DATE, estimasi_biaya DECIMAL(15,2), file_proposal VARCHAR(255), status ENUM('Draft', 'Submitted', 'Verified') DEFAULT 'Draft', created_by INT, created_at DATETIME)
    6. `inbox` (id INT PK AUTO_INCREMENT, user_id_target INT NULL, role_target ENUM('Gembala', 'Bendahara', 'Sekretaris', 'Jemaat') NULL, judul VARCHAR(150), pesan TEXT, link_referensi VARCHAR(255), is_read TINYINT(1) DEFAULT 0, created_at DATETIME)
    7. `feedback` (id INT PK AUTO_INCREMENT, jemaat_id INT NULL, isi_masukan TEXT, tanggal DATETIME, status_tanggapan VARCHAR(50) DEFAULT 'Pending')
    8. `jurnal` (id INT PK AUTO_INCREMENT, transaksi_id INT FK to transaksi(id), tanggal DATE, akun VARCHAR(100), debet DECIMAL(15,2) DEFAULT 0, kredit DECIMAL(15,2) DEFAULT 0, keterangan TEXT)

    Di `database/seeder.sql`, tambahkan seeder data default untuk akun 4 role (password: `password123` di-hash dengan BCRYPT `$2y$10$...`) dan profil jemaat pengujian.
  </action>
  <verify>php -r 'echo file_exists("database/schema.sql") && file_exists("database/seeder.sql") ? "OK" : "FAIL";'</verify>
  <done>File database/schema.sql dan database/seeder.sql berhasil dibuat dengan DDL valid untuk 8 tabel dan data seeder 4 role.</done>
</task>

<task type="auto">
  <name>Buat Helper Database PDO (config/database.php) dan Middleware Auth (includes/auth.php)</name>
  <files>config/database.php, includes/auth.php</files>
  <action>
    1. Di `config/database.php`: buat koneksi PDO ke MySQL dengan penanganan error PDOException, opsi default `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`, `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`. Tetapkan konstanta `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `BASE_URL`.
    2. Di `includes/auth.php`: buat fungsi manajemen session & guard:
       - `start_session_safe()`
       - `is_logged_in()`
       - `get_current_user()`
       - `require_login()`
       - `check_role($allowed_roles)`
       - `set_flash_message($type, $message)` & `get_flash_message()`
  </action>
  <verify>php -l config/database.php && php -l includes/auth.php</verify>
  <done>Koneksi PDO database dan middleware authentication helper bebas dari syntax error dan siap digunakan.</done>
</task>

## Success Criteria
- [ ] Skema database MySQL 8 tabel terdefinisi lengkap di `database/schema.sql`.
- [ ] Data seeder 4 role terbuat di `database/seeder.sql`.
- [ ] Utility PDO `config/database.php` dan auth session helper `includes/auth.php` lulus uji sintaks PHP.
