# ARCHITECTURE.md — System Architecture & Design

## System Overview
Sistem Informasi Manajemen Kas Gereja (GBI Provision MS) menggunakan arsitektur PHP Native Modular (MVC ringan / Separation of Concerns):

```
gbiprovisionms/
├── config/             # Database connection (PDO) & System Constants
├── includes/           # Header, Footer, Sidebar Navigation per Role, Auth Guards
├── auth/               # Controller/Page Login, Logout, & Registrasi Jemaat
├── modules/
│   ├── dashboard/      # Executive & Public Dashboard
│   ├── jemaat/         # Master Data Jemaat (Sekretaris)
│   ├── anggaran/       # Budget Planning & Approval Flow (Bendahara & Gembala)
│   ├── transaksi/      # Kas Masuk/Keluar, Jurnal, Upload Bukti (Bendahara)
│   ├── proposal/       # Proposal & Dokumen Kegiatan (Sekretaris)
│   ├── inbox/          # Notifikasi Lokal System
│   └── feedback/       # Ulasan Pelayanan Kas
├── uploads/            # File bukti transaksi & proposal
└── index.php           # Entry Point / Dashboard Redirect
```

## Database Tables
1. `users` (id, username, password_hash, role, created_at)
2. `jemaat` (id, nik, nama_lengkap, no_telepon, alamat, status_jemaat, user_id, created_at)
3. `anggaran` (id, tahun, nama_pos, jumlah_anggaran, keterangan, status_approval, catatan_revisi, created_by, approved_by, updated_at)
4. `transaksi` (id, no_transaksi, tanggal, jenis_kas, kategori_id, jumlah, bukti_lampiran, keterangan, created_by, created_at)
5. `proposal_kegiatan` (id, judul_kegiatan, tanggal_pelaksanaan, estimasi_biaya, file_proposal, status, created_by, created_at)
6. `inbox` (id, user_id_target, role_target, judul, pesan, link_referensi, is_read, created_at)
7. `feedback` (id, jemaat_id, isi_masukan, tanggal, status_tanggapan)

## Security & Deployment
- Database access using PDO Prepared Statements (mencegah SQL Injection).
- Session-based RBAC Authentication (`check_role()`).
- File Upload validation (MIME types: JPG, PNG, PDF; Max size 2MB).
