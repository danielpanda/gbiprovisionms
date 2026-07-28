# GBI Provision Management System (GBI Provision MS)

> **Sistem Informasi Manajemen Kas & Transparansi Keuangan Gereja GBI**  
> Built with **PHP Native**, **MySQL**, and **Bootstrap 5**. Ready for 100% deployment on free hosting **InfinityFree**.

---

## 📌 Deskripsi Sistem

GBI Provision MS adalah aplikasi manajemen kas gereja modular yang akuntabel, transparan, dan efisien. Sistem ini menghubungkan 4 peran (*roles*): **Gembala**, **Bendahara**, **Sekretaris**, dan **Jemaat** dalam satu ekosistem pengelolaan keuangan, perencanaan anggaran, verifikasi kegiatan, serta transparansi laporan kas real-time.

### ✨ Fitur Utama Berdasarkan Role
1. **Gembala**:
   - Executive Dashboard dengan visualisasi grafik **Chart.js** (Bar Chart Tren Bulanan & Pie Chart Kategori).
   - Filter Analitik Periode Kas (Bulan/Tahun & Custom Date Range).
   - Approval/Penolakan Pengajuan Anggaran dengan Catatan Revisi.
   - Peninjauan & Tanggapan Internal Feedback Pelayanan Keuangan.
2. **Bendahara**:
   - Executive Dashboard Keuangan & Filter Periode.
   - Input Draft Anggaran Tahunan & Resubmit Revisi Anggaran.
   - Pencatatan Transaksi Kas Masuk & Kas Keluar + Upload Bukti fisik/transfer (JPG, PNG, PDF max 2MB).
   - Otomatisasi Pembukuan Jurnal Umum & Buku Besar dengan *Running Balance*.
   - Tanggapan Internal Feedback Pelayanan Keuangan.
3. **Sekretaris**:
   - Manajemen Master Data Jemaat dengan validasi unik NIK 16-digit.
   - Pengajuan Proposal Kegiatan Gereja + Upload Berkas Dokumen Administrasi (PDF, DOC, DOCX max 5MB).
4. **Jemaat**:
   - Registrasi Mandiri Jemaat (dengan validasi NIK unik).
   - Public Dashboard Transparansi Kas Jemaat (Laporan Agregat Saldo & Grafik Alokasi Pelayanan).
   - Input Masukan / Feedback Pelayanan Keuangan & Melihat Balasan Pengurus.
5. **Sistem Notifikasi Internal**:
   - Internal Database Notification (`table inbox`) untuk memberitahukan approval, proposal, dan feedback tanpa gateway berbayar.

---

## 🛠️ Teknologi & Arsitektur

- **Language**: PHP Native (Strict Clean Architecture, Session Guards, PDO Prepared Statements).
- **Database**: MySQL / MariaDB (InnoDB Engine with Foreign Key Integrity).
- **Frontend & Styling**: Bootstrap 5, FontAwesome 6, Chart.js 4.x CDN.
- **Routing**: Explicit Page-Based Routing (Tanpa ketergantungan rewrite htaccess keras, 100% kompatibel di InfinityFree).

---

## 📁 Struktur Direktori Project

```text
gbiprovisionms/
├── auth/                       # Modul Autentikasi
│   ├── login.php               # Form Login Multi-Role
│   ├── register.php            # Registrasi Mandiri Jemaat
│   └── logout.php              # Logout & Session Destroy
├── config/                     # Konfigurasi Database PDO
│   └── database.php            # DB Credentials & Connection Helper
├── database/                   # Schema DDL & Seeders
│   ├── schema.sql              # Skema Tabel Database DDL
│   ├── seeder.sql              # Test Data Seeders
│   └── gbiprovisionms_full.sql # Consolidated Database Dump (DDL + Seeders)
├── includes/                   # Layout & Components Reusable
│   ├── auth.php                # Session Guard & Role Authorization
│   ├── header.php              # Bootstrap 5 HTML Header
│   ├── footer.php              # Footer & Chart.js/Bootstrap Scripts
│   └── sidebar.php             # Dynamic Sidebar Navigation
├── modules/                    # Modul Utama Aplikasi
│   ├── anggaran/               # Perencanaan & Approval Anggaran
│   ├── buku_besar/             # Buku Besar & Saldo Berjalan
│   ├── dashboard/              # Executive Dashboard & Transparansi Jemaat
│   │   ├── index.php           # Executive Dashboard (Gembala & Bendahara)
│   │   ├── jemaat.php          # Public Dashboard Transparansi Jemaat
│   │   └── transparansi.php    # Alias Dashboard Transparansi
│   ├── feedback/               # Masukan Jemaat & Tanggapan Internal
│   ├── inbox/                  # System Inbox Notifications
│   ├── jemaat/                 # Master Data Jemaat (Sekretaris)
│   ├── jurnal/                 # Jurnal Umum (Semi-Auto Double Entry)
│   ├── proposal/               # Proposal Kegiatan Gereja
│   └── transaksi/              # Input Kas Masuk/Keluar + Upload Bukti
├── uploads/                    # File Upload Storage
│   ├── bukti_transaksi/        # Bukti Transfer / Nota Transaksi
│   └── proposals/              # Berkas Proposal Kegiatan
├── README.md                   # Panduan Instalasi & Deployment
└── index.php                   # Entry Point Redirector
```

---

## 🔑 Kredensial Pengujian (Default Test Accounts)

> **Password default seluruh akun di bawah**: `password123`

| Username | Role | Hak Akses Utama |
|----------|------|-----------------|
| `gembala` | Gembala | Executive Dashboard, Approval Anggaran, Review Feedback |
| `bendahara` | Bendahara | Executive Dashboard, Input Transaksi Kas, Jurnal, Buku Besar, Draft Anggaran |
| `sekretaris` | Sekretaris | Master Data Jemaat, Input Proposal Kegiatan |
| `jemaat1` | Jemaat | Transparansi Kas Jemaat, Input Feedback & Masukan |

---

## 🚀 Panduan Instalasi Lokal (XAMPP / Laragon)

1. **Clone / Copy Project**:
   Letakkan folder `gbiprovisionms` ke dalam direktori `htdocs` (XAMPP) atau `www` (Laragon).
2. **Import Database**:
   - Buka `http://localhost/phpmyadmin`.
   - Buat database baru dengan nama `gbiprovisionms`.
   - Import file `database/gbiprovisionms_full.sql`.
3. **Konfigurasi Database Connection**:
   Buka `config/database.php` dan sesuaikan kredensial jika berbeda:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'gbiprovisionms');
   ```
4. **Jalankan Aplikasi**:
   Akses `http://localhost/gbiprovisionms/` di browser.

---

## 🌐 Panduan Deployment ke InfinityFree Hosting

InfinityFree adalah layanan web hosting gratis PHP Native & MySQL. Ikuti langkah deployment berikut:

### Langkah 1: Buat Akun & Database di InfinityFree
1. Login ke [Control Panel InfinityFree](https://cpanel.epizy.com/).
2. Buka menu **MySQL Databases**, buat database baru (misal: `if0_38000000_gbiprovisionms`).
3. Catat rincian koneksi:
   - **MySQL Hostname**: `sqlXXX.epizy.com` (sesuai cPanel Anda).
   - **MySQL Username**: `if0_38000000`.
   - **MySQL Password**: (password akun vPanel InfinityFree Anda).
   - **MySQL Database Name**: `if0_38000000_gbiprovisionms`.

### Langkah 2: Import Database DDL via phpMyAdmin
1. Di Control Panel InfinityFree, klik **phpMyAdmin** untuk masuk ke database baru Anda.
2. Klik tab **Import**, pilih file `database/gbiprovisionms_full.sql`.
3. Klik **Go / Kirim** dan pastikan seluruh 8 tabel & seeder berhasil dibuat.

### Langkah 3: Update Konfigurasi Connection
Buka file `config/database.php` pada folder local Anda, ubah nilai konstanta database sesuai kredensial InfinityFree:
```php
define('DB_HOST', 'sqlXXX.epizy.com'); // Sesuaikan Hostname InfinityFree
define('DB_USER', 'if0_38000000');     // Username DB InfinityFree
define('DB_PASS', 'PasswordVpanelAnda'); 
define('DB_NAME', 'if0_38000000_gbiprovisionms');
```

### Langkah 4: Upload File Aplikasi via FTP / File Manager
1. Buka **File Manager** InfinityFree (atau gunakan FTP client seperti FileZilla).
2. Masuk ke folder `htdocs/`.
3. Unggah seluruh isi folder project `gbiprovisionms` ke dalam `htdocs/`.
4. Pastikan folder `uploads/bukti_transaksi/` dan `uploads/proposals/` sudah ter-upload dan memiliki permission WRITE (`755` atau `777`).

### Langkah 5: Pengujian Deployment
Akses domain gratis InfinityFree Anda (contoh: `http://namadomainanda.infinityfreeapp.com/`).
- Uji login menggunakan akun `gembala`, `bendahara`, `sekretaris`, dan `jemaat1`.
- Coba fitur upload bukti transaksi dan pengiriman feedback untuk memastikan file upload & notifikasi inbox berjalan sempurna.

---

## 🛡️ Lisensi & Hak Cipta
Hak Cipta © 2026 **GBI Provision Management System**. Dikembangkan untuk transparansi dan akuntabilitas keuangan gereja.
