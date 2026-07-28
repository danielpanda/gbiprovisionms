---
phase: 5
plan: 2
wave: 1
---

# Plan 5.2: Public Dashboard Transparansi Kas Jemaat & Modul Feedback Pelayanan Keuangan

## Objective
Membangun Public Dashboard Transparansi Kas khusus untuk user `Jemaat` yang telah terautentikasi (Logged-In) serta membangun Modul Feedback Pelayanan Keuangan yang memfasilitasi pengiriman masukan oleh Jemaat/Gembala dan pemberian balasan/tanggapan internal oleh Bendahara/Gembala dilengkapi notifikasi inbox otomatis.

## Context
- .gsd/SPEC.md
- .gsd/DECISIONS.md
- .gsd/phases/5/RESEARCH.md
- includes/header.php
- includes/sidebar.php
- includes/footer.php
- database/schema.sql
- modules/dashboard/index.php
- modules/feedback/index.php

## Tasks

<task type="auto">
  <name>Dashboard Transparansi Kas Jemaat (Agregat & Grafik)</name>
  <files>
    modules/dashboard/jemaat.php
    modules/dashboard/index.php
  </files>
  <action>
    1. Buat/lengkapi `modules/dashboard/jemaat.php` (atau integrasikan dalam `modules/dashboard/index.php` khusus untuk `role = 'Jemaat'`):
       - Tampilkan banner transparansi kas gereja yang informatif dan transparan.
       - Tampilkan Stat-Cards: Total Saldo Kas Saat Ini, Total Penerimaan Bulan Ini, dan Total Pengeluaran Pelayanan Bulan Ini.
       - Tampilkan Grafik Ringkasan Transparansi Bulanan (Bar Chart Chart.js) & Pie Chart Distribusi Alokasi Dana Pelayanan.
       - Tampilkan Tabel Agregat Penerimaan (Persembahan Umum, Perpuluhan, Donasi) & Pengeluaran (Operasional, Diakonia, Pembangunan) tanpa mengekspos nama donor individual atau rincian rahasia.
    2. Pastikan hak akses terisolasi untuk role `Jemaat` (user non-Jemaat yang mengakses akan diarahkan ke dashboard sesuai rolenya).
  </action>
  <verify>
    Login sebagai user `Jemaat`, pastikan dashboard menampilkan ringkasan kas agregat dan grafik transparansi tanpa memunculkan rincian identitas jemaat lain.
  </verify>
  <done>
    Dashboard Transparansi Kas Jemaat berfungsi penuh untuk menyajikan laporan keuangan gereja yang akuntabel bagi Jemaat.
  </done>
</task>

<task type="auto">
  <name>Modul Feedback Pelayanan Keuangan & Balasan Internal</name>
  <files>
    modules/feedback/index.php
    modules/feedback/kirim.php
    modules/feedback/tanggap.php
  </files>
  <action>
    1. Buat `modules/feedback/kirim.php`:
       - Form input feedback/masukan untuk Jemaat dan Gembala dengan textarea `isi_masukan`.
       - Saat disubmit, simpan ke tabel `feedback` (`status_tanggapan = 'Pending'`).
       - Otomatis buat 2 entri notifikasi di tabel `inbox`: satu untuk `role_target = 'Bendahara'` dan satu untuk `role_target = 'Gembala'` dengan pesan: "Feedback baru diterima dari Jemaat".
    2. Buat `modules/feedback/index.php`:
       - Untuk Jemaat: Tampilkan histori masukan yang pernah dikirimkan beserta tanggapan/balasan dari pengurus gereja.
       - Untuk Bendahara & Gembala: Tampilkan seluruh daftar masukan dari jemaat, filter status (`Pending`, `Responded`, `Archived`), serta tombol "Beri Tanggapan".
    3. Buat `modules/feedback/tanggap.php`:
       - Modal/form untuk Bendahara atau Gembala menginput `tanggapan_internal`.
       - Update record `feedback` (`tanggapan_internal`, `responded_by = $_SESSION['user_id']`, `responded_at = NOW()`, `status_tanggapan = 'Responded'`).
       - Otomatis buat entri notifikasi di `inbox` untuk `user_id_target` (jemaat pembuat feedback) dengan pesan: "Feedback Anda telah ditanggapi oleh Pengurus Gereja".
  </action>
  <verify>
    Kirim feedback sebagai Jemaat, pastikan notifikasi inbox masuk ke Bendahara/Gembala. Beri balasan sebagai Bendahara, pastikan status berubah menjadi 'Responded' dan Jemaat menerima notifikasi balasan.
  </verify>
  <done>
    Modul Feedback Pelayanan Keuangan beserta alur balasan internal dan notifikasi inbox otomatis berjalan lancar.
  </done>
</task>

## Success Criteria
- [ ] User Jemaat dapat mengakses Dashboard Transparansi Kas dengan visualisasi grafik agregat.
- [ ] Jemaat & Gembala dapat mengirim masukan/feedback pelayanan keuangan.
- [ ] Bendahara & Gembala dapat memberikan tanggapan/balasan internal atas feedback.
- [ ] Notifikasi inbox internal otomatis terbuat saat feedback dikirim dan ditanggapi.
