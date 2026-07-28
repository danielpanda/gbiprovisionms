---
phase: 2
plan: 1
wave: 1
---

# Plan 2.1: Master Data Jemaat Module (Sekretaris)

## Objective
Membangun modul pengelolaan Master Data Jemaat untuk Sekretaris yang mendukung fitur CRUD, pencarian jemaat, validasi keunikan NIK (16 digit), dan opsi pembuatan akun user Jemaat via checkbox.

## Context
- `.gsd/SPEC.md`
- `.gsd/REQUIREMENTS.md`
- `.gsd/DECISIONS.md`
- `.gsd/ARCHITECTURE.md`
- `config/database.php`
- `includes/auth.php`

## Tasks

<task type="auto">
  <name>Buat Tampilan Tabel Master Data Jemaat & Pencarian (modules/jemaat/index.php)</name>
  <files>modules/jemaat/index.php</files>
  <action>
    Di `modules/jemaat/index.php`:
    - Batasi akses menggunakan `check_role(['Sekretaris', 'Gembala'])`.
    - Buat tabel Bootstrap 5 yang menampilkan daftar jemaat (NIK, Nama Lengkap, No. Telepon, Alamat, Status, Status Akun User).
    - Tambahkan fitur pencarian (keyword NIK / Nama) dan filter status jemaat.
    - Sediakan tombol 'Tambah Jemaat', 'Edit', dan 'Hapus / Non-aktifkan'.
  </action>
  <verify>php -l modules/jemaat/index.php</verify>
  <done>Halaman daftar master data jemaat siap digunakan dan terproteksi hak akses role.</done>
</task>

<task type="auto">
  <name>Buat Form Handlers CRUD Jemaat & Validasi NIK (modules/jemaat/tambah.php, modules/jemaat/edit.php, modules/jemaat/hapus.php)</name>
  <files>modules/jemaat/tambah.php, modules/jemaat/edit.php, modules/jemaat/hapus.php</files>
  <action>
    1. `modules/jemaat/tambah.php`: Form masukan (NIK 16-digit, Nama Lengkap, No. Telepon, Alamat, Status Jemaat).
       - Sertakan checkbox "Buatkan Akun User Login Jemaat". Jika dicentang, minta Username & Password, hashing BCRYPT, lalu simpan ke tabel `users` (role Jemaat) & hubungkan `user_id`.
       - Lakukan validasi unisitas NIK di database.
    2. `modules/jemaat/edit.php`: Form pengubahan data jemaat & pembaruan record di tabel `jemaat`.
    3. `modules/jemaat/hapus.php`: Proses penanganan penghapusan / non-aktifkan status jemaat secara aman.
  </action>
  <verify>php -l modules/jemaat/tambah.php && php -l modules/jemaat/edit.php && php -l modules/jemaat/hapus.php</verify>
  <done>Fitur Tambah, Edit, Hapus jemaat dengan validasi NIK unik dan akun user opsional terimplementasi tanpa kesalahan sintaks.</done>
</task>

## Success Criteria
- [ ] Sekretaris dapat melihat daftar master jemaat dengan pencarian NIK & Nama.
- [ ] Validasi NIK unik 16-digit mencegah input duplikat.
- [ ] Checkbox pembuatkan akun user Jemaat opsional berfungsi memasukkan data ke tabel `users` & `jemaat`.
