# SPEC.md — Project Specification

> **Status**: `FINALIZED`

## Vision
Membangun Sistem Informasi Manajemen Kas Gereja (GBI Provision MS) berbasis PHP Native dan MySQL yang transparan, akuntabel, dan efisien. Sistem ini menghubungkan Gembala, Bendahara, Sekretaris, dan Jemaat dalam satu ekosistem pengelolaan keuangan, perencanaan anggaran, verifikasi kegiatan, serta transparansi laporan kas real-time yang siap di-host pada platform InfinityFree.

## Goals
1. **Otentikasi & Manajemen Multi-Role**: Menyediakan hak akses terisolasi untuk Gembala, Bendahara, Sekretaris, dan Jemaat (termasuk registrasi mandiri jemaat dengan validasi NIK unik).
2. **Perencanaan Anggaran & Workflow Approval**: Mengakomodasi penyusunan draft anggaran tahunan oleh Bendahara dan approval/penolakan oleh Gembala beserta catatan revisi.
3. **Pencatatan Transaksi Kas & Jurnal**: Mengelola transaksi kas masuk dan keluar dilengkapi upload bukti transaksi, pencatatan ke jurnal umum, buku besar, dan pembaruan saldo real-time.
4. **Master Data & Proposal Kegiatan**: Memfasilitasi Sekretaris dalam mengelola data jemaat serta pengajuan proposal dan verifikasi dokumen kegiatan gereja.
5. **Dashboard Transparansi & Notifikasi Inbox**: Menyajikan dashboard tren keuangan eksekutif dan public dashboard untuk transparansi jemaat, serta notifikasi internal berbasis tabel `inbox`.

## Non-Goals (Out of Scope)
- **Payment Gateway Otomatis**: Tidak mengintegrasikan Midtrans/Xendit; pencatatan keuangan dilakukan manual berdasarkan bukti transaksi fisik/transfer.
- **SMS/WhatsApp Gateway External**: Notifikasi terbatas pada notifikasi internal (*in-app inbox*) melalui tabel database `inbox`.
- **Framework Berat (Laravel/Symfony)**: Menggunakan PHP Native agar dapat berjalan fleksibel pada hosting gratis InfinityFree tanpa ketergantungan terminal/Composer di server.

## Users
- **Gembala**: Meninjau dashboard real-time, memberikan approval pengajuan anggaran (> threshold), dan menginput feedback.
- **Bendahara**: Menginput draft anggaran tahunan, mencatat transaksi masuk/keluar + bukti, dan memproses pencairan dana setelah approval.
- **Sekretaris**: Mengelola data jemaat (validasi NIK) dan menginput proposal serta dokumen administrasi kegiatan.
- **Jemaat**: Registrasi mandiri, melihat public dashboard transparansi kas gereja, dan mengirim ulasan/masukan.

## Constraints
- **Tech Stack**: HTML5, CSS3, Bootstrap 5, PHP Native, MySQL.
- **Hosting**: InfinityFree (Dukungan PHP Native + phpMyAdmin).
- **Notifikasi**: Internal local database table (`inbox`).

## Success Criteria
- [ ] Berhasil melakukan autentikasi login 4 role & registrasi mandiri jemaat.
- [ ] Pengelolaan master data jemaat berjalan dengan validasi unisitas NIK.
- [ ] Workflow pengajuan anggaran oleh Bendahara dan approval/penolakan oleh Gembala berfungsi dengan catatan revisi.
- [ ] Transaksi kas masuk/keluar tercatat lengkap dengan lampiran bukti & memperbarui saldo kas real-time.
- [ ] Sekretaris dapat mengajukan proposal kegiatan dan meneruskannya ke Bendahara.
- [ ] Public Dashboard transparansi kas dapat diakses jemaat secara real-time.
- [ ] Notifikasi lokal pada tabel `inbox` otomatis terbuat saat ada aktivitas/approval/feedback.
