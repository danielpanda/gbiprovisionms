---
phase: 1
plan: 2
wave: 2
---

# Plan 1.2: UI Foundation & Multi-Role Authentication System

## Objective
Membangun layout UI dasar Bootstrap 5 (Header, Footer, Navigation Sidebar per role), halaman Login multi-role, Halaman Registrasi Mandiri Jemaat (dengan validasi NIK unik), handler Logout, dan Landing Page / Dashboard Redirect (`index.php`).

## Context
- `.gsd/SPEC.md`
- `.gsd/REQUIREMENTS.md`
- `.gsd/DECISIONS.md`
- `.gsd/ARCHITECTURE.md`
- `.gsd/phases/1/1-PLAN.md`

## Tasks

<task type="auto">
  <name>Buat Layout Component Bootstrap 5 (includes/header.php, includes/footer.php, includes/sidebar.php, assets/css/style.css)</name>
  <files>includes/header.php, includes/footer.php, includes/sidebar.php, assets/css/style.css</files>
  <action>
    1. `assets/css/style.css`: Styling kustom modern (glassmorphism subtle, dashboard cards, badge status, responsive navbar/sidebar).
    2. `includes/header.php`: Top HTML structure, meta tags, Bootstrap 5 CSS CDN, FontAwesome/Bootstrap Icons CDN, custom CSS link, Flash Alert message container.
    3. `includes/sidebar.php`: Navigation bar dengan logika dinamis sesuai role user yang sedang login (Gembala, Bendahara, Sekretaris, Jemaat), indikator role badge, dan link menu masing-masing.
    4. `includes/footer.php`: Bottom HTML footer, Bootstrap 5 JS Bundle CDN, script pembuka/penutup.
  </action>
  <verify>php -l includes/header.php && php -l includes/footer.php && php -l includes/sidebar.php</verify>
  <done>Seluruh file layout UI base terbuat dan lulus pemeriksaan sintaks PHP.</done>
</task>

<task type="auto">
  <name>Buat Halaman Auth (auth/login.php, auth/register.php, auth/logout.php, index.php)</name>
  <files>auth/login.php, auth/register.php, auth/logout.php, index.php</files>
  <action>
    1. `auth/login.php`: Form login Bootstrap 5 (Username & Password). Verifikasi password via `password_verify()`. Jika sukses, simpan session `user_id`, `username`, `role` dan redirect ke dashboard/landing. Jika gagal, tampilkan pesan error flash.
    2. `auth/register.php`: Form registrasi mandiri khusus Jemaat (NIK, Nama Lengkap, No Telepon, Alamat, Username, Password). Lakukan validasi unisitas NIK & Username di database. Otomatis buat data di tabel `users` (role Jemaat) dan tabel `jemaat`.
    3. `auth/logout.php`: Hancurkan session dan redirect ke `auth/login.php` dengan pesan sukses logout.
    4. `index.php`: Entry point utama aplikasi. Jika user sudah login, redirect ke `modules/dashboard/index.php`. Jika belum login, redirect ke `auth/login.php`.
  </action>
  <verify>php -l auth/login.php && php -l auth/register.php && php -l auth/logout.php && php -l index.php</verify>
  <done>Sistem otentikasi login, registrasi Jemaat, logout, dan pengarah index.php terimplementasi tanpa kesalahan sintaks.</done>
</task>

## Success Criteria
- [ ] Base layout component (Header, Footer, Dynamic Role Sidebar, CSS) siap digunakan.
- [ ] Login multi-role (Gembala, Bendahara, Sekretaris, Jemaat) dengan BCRYPT password verification berfungsi.
- [ ] Registrasi mandiri Jemaat dengan NIK unik & validasi username terimplementasi.
- [ ] Script `index.php` dan `auth/logout.php` berfungsi dengan manajemen session yang aman.
