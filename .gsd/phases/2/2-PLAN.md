---
phase: 2
plan: 2
wave: 2
---

# Plan 2.2: Proposal Kegiatan, Upload Document & Local Inbox Module

## Objective
Membangun modul pengajuan proposal kegiatan oleh Sekretaris lengkap dengan unggah dokumen PDF/DOC/DOCX (storage `uploads/proposals/`), pembuatan notifikasi otomatis ke Bendahara pada tabel `inbox`, dan modul peninjauan notifikasi inbox (`modules/inbox/index.php`).

## Context
- `.gsd/SPEC.md`
- `.gsd/REQUIREMENTS.md`
- `.gsd/DECISIONS.md`
- `.gsd/ARCHITECTURE.md`
- `config/database.php`
- `includes/auth.php`

## Tasks

<task type="auto">
  <name>Buat Modul Proposal Kegiatan & File Upload (modules/proposal/index.php, modules/proposal/tambah.php)</name>
  <files>modules/proposal/index.php, modules/proposal/tambah.php</files>
  <action>
    1. `modules/proposal/index.php`: Daftar proposal kegiatan (Judul, Tanggal Pelaksanaan, Estimasi Biaya, Status, File Proposal, Tanggal Input). Akses untuk Sekretaris, Bendahara, & Gembala.
    2. `modules/proposal/tambah.php`: Form input proposal kegiatan oleh Sekretaris.
       - Input Judul Kegiatan, Tanggal Pelaksanaan, Estimasi Biaya, & File Proposal (PDF, DOC, DOCX; Maks 5MB).
       - Simpan file yang diunggah ke direktori `uploads/proposals/` dengan sanitasi nama berkas unik (`time()_filename`).
       - Setelah proposal disimpan, otomatis masukkan notifikasi ke tabel `inbox`:
         `INSERT INTO inbox (role_target, judul, pesan, link_referensi) VALUES ('Bendahara', 'Proposal Kegiatan Baru', 'Sekretaris mengajukan proposal: [Judul]', 'modules/proposal/index.php')`.
  </action>
  <verify>php -r 'echo file_exists("modules/proposal/index.php") && file_exists("modules/proposal/tambah.php") ? "OK" : "FAIL";'</verify>
  <done>Modul proposal kegiatan dengan pengunggahan dokumen dan pemicu notifikasi otomatis ke Bendahara terimplementasi.</done>
</task>

<task type="auto">
  <name>Buat Modul Local Inbox Viewer & Status Baca (modules/inbox/index.php, modules/inbox/baca.php)</name>
  <files>modules/inbox/index.php, modules/inbox/baca.php</files>
  <action>
    1. `modules/inbox/index.php`: Menampilkan daftar notifikasi pesan inbox yang relevan untuk user/role saat ini (`user_id_target = CURRENT_USER_ID OR role_target = CURRENT_ROLE`). Tampilkan status unread/read, tanggal, dan link referensi.
    2. `modules/inbox/baca.php`: Handler untuk mengubah status `is_read = 1` pada pesan notifikasi dan me-redirect ke `link_referensi` terkait.
  </action>
  <verify>php -r 'echo file_exists("modules/inbox/index.php") && file_exists("modules/inbox/baca.php") ? "OK" : "FAIL";'</verify>
  <done>Modul Notifikasi Inbox internal dengan penandaan pesan dibaca (*is_read*) terimplementasi.</done>
</task>

## Success Criteria
- [ ] Sekretaris dapat mengajukan proposal kegiatan dan mengunggah dokumen PDF/DOC/DOCX.
- [ ] Pengajuan proposal otomatis memicu notifikasi baru pada tabel `inbox` yang ditujukan untuk `Bendahara`.
- [ ] User dapat melihat notifikasi inbox sesuai role & mengubah status pesan menjadi dibaca.
