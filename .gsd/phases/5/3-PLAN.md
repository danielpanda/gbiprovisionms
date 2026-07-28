---
phase: 5
plan: 3
wave: 2
---

# Plan 5.3: Integration Polish, Schema Migration & InfinityFree Deployment Packaging

## Objective
Melakukan migrasi dan pembaruan DDL tabel `feedback`, mengonsolidasikan database dump utuh (`database/gbiprovisionms_full.sql`), menyelaraskan konsistensi UI Bootstrap 5 di seluruh modul, serta menyusun dokumentasi deployment resmi (`README.md`) untuk hosting InfinityFree.

## Context
- .gsd/SPEC.md
- .gsd/DECISIONS.md
- .gsd/phases/5/RESEARCH.md
- database/schema.sql
- database/seeder.sql
- config/database.php
- README.md

## Tasks

<task type="auto">
  <name>Pembaruan Schema DDL Feedback & Dump Database Utuh</name>
  <files>
    database/schema.sql
    database/seeder.sql
    database/gbiprovisionms_full.sql
  </files>
  <action>
    1. Perbarui `database/schema.sql`:
       - Tambahkan kolom `tanggapan_internal TEXT NULL`, `responded_by INT NULL`, dan `responded_at DATETIME NULL` pada tabel `feedback` beserta Foreign Key constraint `responded_by` ke `users(id)`.
    2. Perbarui `database/seeder.sql`:
       - Tambahkan contoh seeders data feedback yang sudah berstatus `Pending` dan `Responded` untuk pengujian instan.
    3. Buat `database/gbiprovisionms_full.sql`:
       - Gabungkan seluruh DDL skema 8 tabel dan data awal seeders dalam 1 file SQL utuh yang siap di-import via phpMyAdmin InfinityFree tanpa error.
  </action>
  <verify>
    Verifikasi struktur tabel `feedback` dan pastikan file `database/gbiprovisionms_full.sql` berisi skema dan seeder utuh tanpa syntax error SQL.
  </verify>
  <done>
    Skema database `feedback` ter-update dan file `database/gbiprovisionms_full.sql` siap di-import ke server hosting.
  </done>
</task>

<task type="auto">
  <name>UI Consistency Polish & Dokumentasi Deployment InfinityFree</name>
  <files>
    includes/header.php
    includes/sidebar.php
    includes/footer.php
    README.md
  </files>
  <action>
    1. Perbarui UI & Asset Polish:
       - Pastikan menu sidebar di `includes/sidebar.php` menyorot modul yang aktif secara tepat (termasuk modul Transparansi, Feedback, Transaksi, Proposal, Anggaran, Jemaat, dan Inbox).
       - Pastikan alert pesan (flash messages) di Bootstrap 5 tampil rapi di seluruh modul.
       - Pastikan folder uploads (`uploads/proposals/` dan `uploads/bukti_transaksi/`) memiliki `.gitkeep` agar terstruktur dengan baik.
    2. Buat `README.md`:
       - Tuliskan panduan sistem GBI Provision Management System secara komprehensif:
         - Deskripsi & Spesifikasi Teknologi (PHP Native, MySQL, Bootstrap 5).
         - Struktur Folder Project.
         - Langkah-langkah Instalasi Lokal (XAMPP / Laragon / Native PHP).
         - Kredensial Akun Default Testing (Gembala, Bendahara, Sekretaris, Jemaat).
         - Panduan Deployment Langkah-demi-Langkah ke Hosting InfinityFree:
           1. Upload file via FTP/File Manager.
           2. Import `database/gbiprovisionms_full.sql` di phpMyAdmin InfinityFree.
           3. Konfigurasi `config/database.php` (DB_HOST, DB_USER, DB_PASS, DB_NAME).
           4. Uji coba otentikasi & pengunggahan bukti.
  </action>
  <verify>
    Periksa seluruh tautan navigasi di aplikasi, dan pastikan `README.md` memuat panduan deployment InfinityFree yang lengkap dan akurat.
  </verify>
  <done>
    UI aplikasi bersih dan konsisten, serta dokumentasi `README.md` siap untuk panduan deployment InfinityFree.
  </done>
</task>

## Success Criteria
- [ ] Schema database `feedback` diperbarui dengan kolom balasan internal.
- [ ] Database dump `database/gbiprovisionms_full.sql` tercipta dan valid.
- [ ] Navigasi sidebar & UI Bootstrap 5 konsisten di seluruh role user.
- [ ] File `README.md` berisi panduan instalasi lokal & deployment InfinityFree yang lengkap.
