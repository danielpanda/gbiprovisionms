---
phase: 5
plan: 1
wave: 1
---

# Plan 5.1: Executive Dashboard (Gembala & Bendahara) dengan Chart.js & Filter Periode

## Objective
Membangun modul Executive Dashboard untuk role Gembala dan Bendahara yang menampilkan visualisasi grafik tren keuangan bulanan (Bar Chart) dan komposisi kas per kategori akun (Pie/Doughnut Chart) berbasis Chart.js CDN, dilengkapi Stat-Cards saldo kas real-time, serta filter periode (Bulan/Tahun dan Custom Date Range).

## Context
- .gsd/SPEC.md
- .gsd/DECISIONS.md
- .gsd/phases/5/RESEARCH.md
- includes/header.php
- includes/sidebar.php
- includes/footer.php
- config/database.php
- modules/dashboard/index.php

## Tasks

<task type="auto">
  <name>Integrasi Chart.js & Helper Data Analitik Dashboard</name>
  <files>
    includes/footer.php
    modules/dashboard/index.php
  </files>
  <action>
    1. Tambahkan CDN Chart.js (v4.x) pada `includes/footer.php` agar komponen grafik dapat di-render secara optimal di halaman dashboard.
    2. Pada `modules/dashboard/index.php` (khusus role Gembala & Bendahara):
       - Tambahkan form filter periode: Pilihan Tahun (`tahun`), Pilihan Bulan (`bulan`), serta Rentang Tanggal (`start_date` dan `end_date`).
       - Tulis query agregasi data kas real-time:
         - Total Saldo Kas (Kas Masuk - Kas Keluar).
         - Total Kas Masuk & Total Kas Keluar periode terpilih.
         - Data tren bulanan (12 bulan) untuk Chart.js Bar Chart (Pemasukan vs Pengeluaran).
         - Data distribusi per kategori untuk Chart.js Pie/Doughnut Chart (Kategori Pemasukan & Kategori Pengeluaran).
       - Render Stat-Cards visual (Bootstrap 5 cards dengan icon FontAwesome/SVG) untuk Saldo Kas, Total Masuk, Total Keluar, dan Jumlah Transaksi.
       - Render 2 canvas Chart.js: `#chartTrenKas` (Bar Chart Pemasukan vs Pengeluaran) dan `#chartKategoriKas` (Pie/Doughnut Chart Kategori).
  </action>
  <verify>
    Buka `modules/dashboard/index.php` sebagai Gembala/Bendahara, pastikan Stat-Cards dan grafik Chart.js tampil responsif serta filter periode memperbarui data statistik.
  </verify>
  <done>
    Executive Dashboard untuk Gembala & Bendahara berhasil menampilkan visualisasi Chart.js bulanan, stat-cards saldo real-time, dan mendukung filter periode.
  </done>
</task>

<task type="auto">
  <name>Filter Kategori & Export/Tabel Ringkasan Kas Eksekutif</name>
  <files>
    modules/dashboard/index.php
  </files>
  <action>
    1. Lengkapi `modules/dashboard/index.php` dengan Tabel Ringkasan Kas per Kategori di bawah grafik.
    2. Tampilkan perbandingan Pemasukan vs Pengeluaran per Kategori Akun beserta persentase kontribusi.
    3. Tambahkan tombol pencetakan/export ringkasan ke format cetak sederhana (`window.print()` / Printable CSS view) untuk laporan rapat majelis/gembala.
  </action>
  <verify>
    Pastikan Tabel Ringkasan Kas per Kategori menghitung saldo akhir tiap kategori secara akurat dan tombol cetak laporan siap digunakan.
  </verify>
  <done>
    Tabel ringkasan kas eksekutif dan fitur cetak laporan ringkas siap digunakan oleh Gembala & Bendahara.
  </done>
</task>

## Success Criteria
- [ ] Executive Dashboard menampilkan Stat-Cards Saldo Kas Real-time, Total Masuk, dan Total Keluar.
- [ ] Visualisasi Chart.js (Bar Chart Tren Bulanan & Pie Chart Kategori) berfungsi tanpa error JS.
- [ ] Filter periode (Bulan, Tahun, Custom Date Range) secara akurat memperbarui data grafik dan stat-cards.
