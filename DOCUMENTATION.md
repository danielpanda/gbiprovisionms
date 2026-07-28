# 📚 Dokumentasi Lengkap GBI Provision Management System (GBI Provision MS)

> **Sistem Informasi Manajemen Kas & Transparansi Keuangan Gereja GBI**  
> *Laporan Dokumentasi Teknis, Arsitektur, Alur Kerja, Diagram Gunacipta (Use Case), Diagram Aktivitas, serta Panduan Pengembangan & Local Running.*

---

## 📌 1. Pendahuluan & Filosofi Arsitektur

### 🔍 Ringkasan Sistem
**GBI Provision Management System** adalah aplikasi manajemen kas gereja modular yang dirancang untuk mewujudkan pengelolaan keuangan yang akuntabel, transparan, dan efisien. Sistem ini menghubungkan 4 aktor utama (**Gembala**, **Bendahara**, **Sekretaris**, dan **Jemaat**) dalam satu ekosistem terpadu.

### 💡 Analogi Sistem & Referensi
- **Analogi Pengelolaan Kas**: Sistem ini bekerja seperti **"Brankas Digital Ber-Kunci Ganda"**. 
  - **Bendahara** bertindak sebagai pemegang kunci transaksi harian (pencatat & pembuku).
  - **Gembala** bertindak sebagai pengawas eksekutif & otorisator anggaran (penyetuju & peninjau).
  - **Sekretaris** bertindak sebagai penyedia data jemaat & pengaju program kegiatan.
  - **Jemaat** bertindak sebagai pemangku kepentingan yang menerima laporan transparansi kas secara terbuka serta memberikan masukan/feedback.
- **Referensi Acuan**:
  - Prinsip Akuntansi Berpasangan (*Double-Entry Bookkeeping*) untuk otomatisasi Jurnal Umum dan Buku Besar (`table jurnal` & `table transaksi`).
  - Standar Keamanan OWASP: Sanitasi input `htmlspecialchars()`, autentikasi berbasis sesi (*Session Guard*), dan pencegahan SQL Injection via *PDO Prepared Statements*.

---

## 🛠️ 2. Tech-Stack & Peran Setiap Teknologi

Berikut adalah rincian seluruh teknologi yang digunakan dalam proyek ini beserta fungsi spesifiknya dalam arsitektur aplikasi:

| Teknologi | Kategori | Peran & Kegunaan Spesifik dalam Proyek |
|---|---|---|
| **PHP (PHP Native 8.x)** | Backend Language | <ul><li>Mengelola seluruh *Business Logic* (pemrosesan data form, validasi server-side).</li><li>Menangani *Session Guard* & Autentikasi Role via [includes/auth.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/auth.php).</li><li>Menjalankan query database aman menggunakan *PDO Prepared Statements*.</li><li>Mengatur *File Uploading* (bukti transaksi & dokumen proposal).</li><li>Otomatisasi pembukuan *Double-Entry* pada Jurnal Umum dan Buku Besar.</li><li>Mengatur *Page-Based Routing* berbasis file `.php`.</li></ul> |
| **HTML (HTML5)** | Frontend Markup | <ul><li>Menyusun struktur dasar halaman web (Semantic HTML5: `<nav>`, `<header>`, `<table>`, `<form>`, `<section>`).</li><li>Membuat elemen form input transaksi, perencanaan anggaran, registrasi jemaat, dan modal dialog.</li></ul> |
| **CSS (Vanilla CSS)** | Frontend Styling | <ul><li>Memberikan kustomisasi visual khusus pada `assets/css/style.css` (jika ada) dan *inline/embedded style*.</li><li>Mengatur *layout sidebar*, efek *hover*, warna gradien login card, dan transparansi status badge.</li></ul> |
| **Bootstrap 5 (v5.3.0)** | CSS Framework | <ul><li>Penyedia sistem Grid Responsif (`container`, `row`, `col-md-*`).</li><li>Penyedia komponen UI modern (Card, Modal, Alert Flash Message, Responsive Table, Form Control, Badges, Buttons).</li><li>Memastikan tampilan *mobile-friendly* dan konsisten tanpa perlu menulis ribuan baris CSS manual.</li></ul> |
| **JavaScript (ES6)** | Client-side Logic | <ul><li>Interaktivitas halaman (konfirmasi hapus data, manipulasi DOM).</li><li>Inisialisasi visualisasi grafik interaktif Chart.js.</li><li>Pemicu komponen interaktif Bootstrap (Modal, Alert dismissible).</li></ul> |
| **Chart.js (v4.x CDN)** | Visualization Library | <ul><li>Menampilkan **Bar Chart** Tren Kas Bulanan (Masuk vs Keluar) pada Executive Dashboard Gembala & Bendahara.</li><li>Menampilkan **Pie Chart** Persentase Kategori Pengeluaran Kas.</li><li>Menampilkan grafik transparansi kas publik pada Dashboard Jemaat.</li></ul> |
| **FontAwesome 6 (CDN)** | Iconography | <ul><li>Menyediakan ikon UI visual di seluruh modul (`fa-church`, `fa-gauge`, `fa-money-bill-wave`, `fa-users`, `fa-envelope`, dll.).</li></ul> |
| **MySQL / MariaDB** | Database Engine | <ul><li>Relational Database Management System (RDBMS) dengan engine **InnoDB**.</li><li>Menjamin integritas data menggunakan *Foreign Key Constraints* (`ON DELETE SET NULL` / `ON DELETE CASCADE`).</li><li>Menyimpan 8 tabel utama: `users`, `jemaat`, `anggaran`, `transaksi`, `proposal_kegiatan`, `inbox`, `feedback`, dan `jurnal`.</li></ul> |
| **Local Inbox System** | Internal Notification | <ul><li>Modul notifikasi internal berbasis tabel database (`table inbox`).</li><li>Mengirim notifikasi otomatis saat ada persetujuan anggaran, pengajuan proposal, atau tanggapan feedback tanpa bergantung pada gateway SMS/Email berbayar (cocok untuk hosting gratisan seperti InfinityFree).</li></ul> |

---

## 📐 3. Diagram Gunacipta (Use Case Diagram) & Diagram Aktivitas (Activity Diagrams)

### 3.1 Use Case Diagram (Diagram Gunacipta)
Diagram berikut menggambarkan hubungan antara 4 Aktor (**Gembala**, **Bendahara**, **Sekretaris**, **Jemaat**) dengan seluruh use case yang ada di dalam sistem.

```mermaid
usecaseDiagram
    actor Gembala as "Gembala (Executive)"
    actor Bendahara as "Bendahara (Finance)"
    actor Sekretaris as "Sekretaris (Admin)"
    actor Jemaat as "Jemaat (Public User)"

    package "GBI Provision Management System" {
        usecase UC_Login as "Login System & Session Guard"
        usecase UC_Register as "Registrasi Mandiri Jemaat"
        usecase UC_ExecDashboard as "Executive Dashboard & Analytics"
        usecase UC_PublicDashboard as "Public Transparansi Kas Dashboard"
        usecase UC_InputKas as "Input Transaksi Kas (Masuk/Keluar) + Upload Bukti"
        usecase UC_JurnalBukuBesar as "Otomatisasi Jurnal Umum & Buku Besar"
        usecase UC_DraftAnggaran as "Input Draft Anggaran Tahunan"
        usecase UC_ApprovalAnggaran as "Review & Approval/Revisi Anggaran"
        usecase UC_MasterJemaat as "Kelola Master Data Jemaat (NIK Validasi)"
        usecase UC_Proposal as "Pengajuan Proposal Kegiatan + Upload File"
        usecase UC_FeedbackInput as "Kirim Feedback / Masukan Pelayanan"
        usecase UC_FeedbackReview as "Tanggapi Internal Feedback Jemaat"
        usecase UC_InboxNotif as "Terima Notifikasi System Inbox"
    }

    Jemaat --> UC_Register
    Jemaat --> UC_Login
    Jemaat --> UC_PublicDashboard
    Jemaat --> UC_FeedbackInput
    Jemaat --> UC_InboxNotif

    Sekretaris --> UC_Login
    Sekretaris --> UC_MasterJemaat
    Sekretaris --> UC_Proposal
    Sekretaris --> UC_FeedbackReview
    Sekretaris --> UC_InboxNotif

    Bendahara --> UC_Login
    Bendahara --> UC_ExecDashboard
    Bendahara --> UC_InputKas
    Bendahara --> UC_JurnalBukuBesar
    Bendahara --> UC_DraftAnggaran
    Bendahara --> UC_Proposal
    Bendahara --> UC_FeedbackReview
    Bendahara --> UC_InboxNotif

    Gembala --> UC_Login
    Gembala --> UC_ExecDashboard
    Gembala --> UC_ApprovalAnggaran
    Gembala --> UC_InputKas
    Gembala --> UC_JurnalBukuBesar
    Gembala --> UC_FeedbackReview
    Gembala --> UC_InboxNotif
```

---

### 3.2 Activity Diagrams (Diagram Aktivitas)

#### 🔄 Activity Diagram 1: Pencatatan Transaksi Kas & Otomatisasi Jurnal (Bendahara)
Alur ketika Bendahara menginput kas masuk atau keluar, yang secara otomatis membentuk pembukuan Jurnal Umum & Buku Besar.

```mermaid
stateDiagram-v2
    [*] --> FormInputKas: Bendahara buka menu Input Transaksi
    FormInputKas --> ValidasiForm: Isi No. Transaksi, Jenis, Kategori, Jumlah, Bukti Lampiran
    
    state ValidasiForm <<choice>>
    ValidasiForm --> FormInputKas: Data tidak lengkap / File > 2MB [Gagal]
    ValidasiForm --> SimpanTransaksi: Data Valid [Sukses]

    SimpanTransaksi --> UploadBukti: Simpan ke `table transaksi`
    UploadBukti --> AutoJurnal: Upload file ke `/uploads/bukti_transaksi/`
    
    state AutoJurnal {
        [*] --> CekJenisKas
        CekJenisKas --> KasMasuk: Jenis = 'Masuk'
        CekJenisKas --> KasKeluar: Jenis = 'Keluar'
        
        KasMasuk --> InsertJurnalMasuk: Debet: Kas, Kredit: Kategori Pendapatan
        KasKeluar --> InsertJurnalKeluar: Debet: Kategori Beban, Kredit: Kas
    }

    AutoJurnal --> UpdateBukuBesar: Jurnal Tersimpan di `table jurnal`
    UpdateBukuBesar --> KirimNotifInbox: Recalculate Running Balance Buku Besar
    KirimNotifInbox --> [*]: Notifikasi otomatis terkirim ke Inbox Gembala
```

---

#### 🔄 Activity Diagram 2: Pengajuan & Approval Anggaran Tahunan (Bendahara & Gembala)
Alur perencanaan anggaran oleh Bendahara hingga proses persetujuan/penolakan oleh Gembala.

```mermaid
stateDiagram-v2
    [*] --> DraftAnggaran: Bendahara Input Pos & Jumlah Anggaran
    DraftAnggaran --> SimpanPending: Status default = 'Pending'
    SimpanPending --> NotifGembala: Kirim pesan ke Inbox Gembala

    NotifGembala --> ReviewGembala: Gembala Buka Menu Peninjauan Anggaran
    ReviewGembala --> KeputusanGembala: Gembala Evaluasi Pos Anggaran

    state KeputusanGembala <<choice>>
    KeputusanGembala --> Approved: Setuju (Click Approve)
    KeputusanGembala --> Rejected: Tolak / Minta Revisi (Click Reject + Catatan)

    Approved --> UpdateStatusApprove: Status `anggaran` = 'Approved'
    Rejected --> UpdateStatusReject: Status `anggaran` = 'Rejected' + Catatan

    UpdateStatusApprove --> NotifBendaharaApprove: Kirim Notifikasi Inbox ke Bendahara
    UpdateStatusReject --> NotifBendaharaReject: Kirim Notifikasi Inbox ke Bendahara

    NotifBendaharaApprove --> [*]
    NotifBendaharaReject --> BendaharaRevisi: Bendahara edit & resubmit anggaran
    BendaharaRevisi --> ReviewGembala
```

---

#### 🔄 Activity Diagram 3: Pengajuan Proposal Kegiatan Gereja (Sekretaris)
Alur Sekretaris mengajukan proposal kegiatan gereja beserta lampiran berkas dokumen.

```mermaid
stateDiagram-v2
    [*] --> FormProposal: Sekretaris Buka Form Proposal
    FormProposal --> InputDataProposal: Isi Judul, Tanggal, Estimasi Biaya & File (PDF/DOC)
    InputDataProposal --> ValidasiFile: Cek Ekstensi & Ukuran File (max 5MB)

    state ValidasiFile <<choice>>
    ValidasiFile --> FormProposal: File tidak sesuai [Error]
    ValidasiFile --> SimpanProposal: Valid [Sukses]

    SimpanProposal --> UploadFile: Insert ke `table proposal_kegiatan` (Status 'Submitted')
    UploadFile --> TriggerInbox: Upload berkas ke `/uploads/proposals/`
    TriggerInbox --> [*]: Kirim Notifikasi Inbox ke Bendahara & Gembala
```

---

#### 🔄 Activity Diagram 4: Pengiriman Feedback Jemaat & Tanggapan Internal
Alur Jemaat memberikan masukan dan pengurus gereja memberikan tanggapan resmi.

```mermaid
stateDiagram-v2
    [*] --> InputFeedback: Jemaat isi form feedback di Dashboard Jemaat
    InputFeedback --> SimpanFeedback: Insert ke `table feedback` (Status 'Pending')
    SimpanFeedback --> NotifPengurus: Kirim Notifikasi Inbox ke Gembala/Bendahara

    NotifPengurus --> BukaMasukan: Pengurus Buka Menu Feedback Pelayanan
    BukaMasukan --> InputTanggapan: Pengurus tulis Tanggapan Internal & Simpan
    InputTanggapan --> UpdateFeedback: Status `feedback` = 'Responded', isi `tanggapan_internal`
    UpdateFeedback --> NotifJemaat: Kirim Notifikasi Inbox Balasan ke Jemaat
    NotifJemaat --> [*]: Jemaat membaca balasan pengurus
```

---

## 🚀 4. Panduan Running di Local (Local Execution Setup)

### 📋 Prasyarat Sistem
1. Web Server Local: **XAMPP** (PHP 8.0+ & MySQL) atau **Laragon**.
2. Web Browser: Google Chrome, Mozilla Firefox, atau Edge.

### ⚙️ Langkah-Langkah Instalasi Lokal

1. **Salin Repository/Folder Project**:
   Letakkan folder `gbiprovisionms` ke dalam direktori server lokal Anda:
   - Jika menggunakan **XAMPP**: `C:/xampp/htdocs/gbiprovisionms/`
   - Jika menggunakan **Laragon**: `C:/laragon/www/gbiprovisionms/`

2. **Import Database MySQL**:
   - Buka browser dan akses `http://localhost/phpmyadmin`.
   - Buat database baru dengan nama `gbiprovisionms`.
   - Pilih database `gbiprovisionms`, klik tab **Import**.
   - Pilih file database konsolidasi: `database/gbiprovisionms_full.sql`.
   - Klik tombol **Go / Kirim**. Pastikan 8 tabel (`users`, `jemaat`, `anggaran`, `transaksi`, `proposal_kegiatan`, `inbox`, `feedback`, `jurnal`) berhasil dibuat beserta data seedernya.

3. **Konfigurasi Koneksi Database**:
   Buka file [config/database.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/config/database.php) dan pastikan parameter koneksi sesuai:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'gbiprovisionms');
   define('BASE_URL', '/gbiprovisionms/');
   ```

4. **Menjalankan Aplikasi**:
   Buka browser Anda dan navigasikan ke URL:
   `http://localhost/gbiprovisionms/`

---

### 🔑 Kredensial Akun Uji Coba (Test Accounts)

> ℹ️ **Password default untuk seluruh akun uji coba**: `password123`

| Username | Role | Hak Akses Utama & Fitur |
|---|---|---|
| `gembala` | **Gembala** | Executive Dashboard (Grafik Kas), Peninjauan & Approval Anggaran, Review Transaksi, Review Jurnal & Buku Besar, Balas Feedback Jemaat. |
| `bendahara` | **Bendahara** | Executive Dashboard, Input Kas Masuk/Keluar (+Upload Bukti), Perencanaan Draft Anggaran, Otomatisasi Jurnal & Buku Besar, Balas Feedback. |
| `sekretaris` | **Sekretaris** | Kelola Master Data Jemaat (Validasi NIK), Pengajuan Proposal Kegiatan (+Upload File), Balas Feedback. |
| `jemaat1` | **Jemaat** | Public Transparansi Kas Dashboard (Grafik Agregat Saldo), Kirim Feedback Pelayanan Keuangan, Lihat Balasan Pengurus. |

---

## 🌱 5. Panduan Onboarding Developer Baru

Selamat datang di tim pengembang **GBI Provision MS**! Berikut adalah hal-hal penting yang wajib Anda pahami sebelum menulis kode.

### 🏛️ 5.1 Prinsip Desain & Konvensi Kode
1. **PHP Native Tanpa Heavy Framework**: Aplikasi dibangun secara murni (*pure PHP Native*) untuk memastikan performa maksimal, ringan, dan kompatibel 100% di web hosting gratisan (seperti InfinityFree).
2. **Explicit Page-Based Routing**: Tidak ada ketergantungan pada file `.htaccess` rewrite yang kompleks. Setiap route dipetakan langsung ke file `.php` dalam folder modul.
3. **Session & Security Guard**: Setiap halaman internal wajib memanggil middleware guard di baris teratas:
   ```php
   require_login();
   check_role(['Gembala', 'Bendahara']); // Batasi role yang diizinkan
   ```
4. **Prepared Statement Mandatory**: Dilarang keras melakukan query SQL dengan penggabungan string langsung (`"SELECT * FROM users WHERE id = $id"`). Gunakan PDO Prepared Statements:
   ```php
   $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
   $stmt->execute([$id]);
   ```
5. **Output Sanitization (XSS Prevention)**: Setiap variabel yang ditampilkan ke HTML wajib dibungkus `htmlspecialchars()`:
   ```php
   <?= htmlspecialchars($row['nama_lengkap']) ?>
   ```

---

### 📁 5.2 Topologi Direktori Proyek

```text
gbiprovisionms/
├── auth/                       # Modul Autentikasi
│   ├── login.php               # Form Login Multi-Role & Auth Controller
│   ├── register.php            # Form Registrasi Mandiri Jemaat
│   └── logout.php              # Logout Controller & Session Destroy
├── config/                     # Konfigurasi Database & Global Constants
│   └── database.php            # Koneksi PDO & Definisi BASE_URL
├── database/                   # File Skema Database SQL
│   ├── schema.sql              # DDL Tabel Database
│   ├── seeder.sql              # Dummy Data Test Accounts
│   └── gbiprovisionms_full.sql # Consolidated Database Dump (DDL + Seeders)
├── includes/                   # Reusable Components & Helpers
│   ├── auth.php                # Session Management & Role Authorization Middleware
│   ├── header.php              # HTML Header, CSS Bootstrap 5, FontAwesome & Navbar Top
│   ├── footer.php              # Closing HTML, Bootstrap Bundle JS, Chart.js
│   └── sidebar.php             # Dynamic Sidebar Navigation (Role-based links)
├── modules/                    # Modul-Modul Utama Aplikasi
│   ├── anggaran/               # Perencanaan & Approval Anggaran Tahunan
│   ├── buku_besar/             # Laporan Buku Besar & Saldo Berjalan
│   ├── dashboard/              # Executive Dashboard & Transparansi Jemaat
│   ├── feedback/               # Layanan Masukan Jemaat & Tanggapan Internal
│   ├── inbox/                  # System Inbox Notifications (Internal Notification)
│   ├── jemaat/                 # Master Data Jemaat (Sekretaris)
│   ├── jurnal/                 # Jurnal Umum (Double-Entry Bookkeeping)
│   ├── proposal/               # Proposal Kegiatan Gereja (Sekretaris)
│   └── transaksi/              # Input Kas Masuk/Keluar + Upload Bukti Lampiran
├── uploads/                    # Folder Penyimpanan File Upload
│   ├── bukti_transaksi/        # Bukti Transfer & Nota Kas (JPG, PNG, PDF)
│   └── proposals/              # Berkas Dokumen Proposal (PDF, DOC, DOCX)
├── DOCUMENTATION.md            # Dokumentasi Teknis Sistem (File Ini)
├── README.md                   # Quick Start & Overview Deployment
└── index.php                   # Entry Point App & Role-Based Redirector
```

---

## 💡 6. Panduan Pengembangan & Modifikasi (How-To Development Guide)

### 🛠️ 6.1 Apa yang Perlu Dikerjakan/Edit Saat Ada Task Baru?

Ketika Anda menerima tugas pengembangan baru (misalnya membuat fitur atau mengubah alur), ikuti *Workflow 4 Langkah* berikut:

1. **Perubahan Skema Database** *(jika ada)*:
   - Edit [database/schema.sql](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/database/schema.sql) atau jalankan perintah SQL via phpMyAdmin.
2. **Backend Logic & Handler**:
   - Buat/edit file pemroses di folder modul terkait ([modules/](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/modules/)).
3. **UI / Template Rendering**:
   - Sertakan layout standar `includes/header.php`, `includes/sidebar.php`, dan `includes/footer.php`.
4. **Navigasi Sidebar**:
   - Update file [includes/sidebar.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/sidebar.php) jika perlu menambah menu/link baru.

---

### 👤 6.2 Langkah-Langkah Menambah Role Baru (Misal: Role 'Auditor')

Jika di masa mendatang gereja membutuhkan peran baru seperti **Auditor** atau **Admin_Sistem**, ikuti 4 langkah ini:

#### Langkah 1: Update ENUM Role di Database
Buka phpMyAdmin atau eksekusi SQL DDL untuk mengubah ENUM kolom `role` pada tabel `users` dan `inbox`:
```sql
ALTER TABLE users MODIFY COLUMN role ENUM('Gembala', 'Bendahara', 'Sekretaris', 'Jemaat', 'Auditor') NOT NULL;
ALTER TABLE inbox MODIFY COLUMN role_target ENUM('Gembala', 'Bendahara', 'Sekretaris', 'Jemaat', 'Auditor') NULL;
```

#### Langkah 2: Update Sidebar Navigation ([includes/sidebar.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/sidebar.php))
Tambahkan kondisi menu khusus untuk role `Auditor`:
```php
<?php elseif ($role === 'Auditor'): ?>
    <li class="<?= (strpos($page, 'jurnal') !== false) ? 'active' : '' ?>">
        <a href="<?= BASE_URL ?>modules/jurnal/index.php"><i class="fa-solid fa-book-journal-whills me-2"></i>Audit Jurnal</a>
    </li>
    <li class="<?= (strpos($page, 'buku_besar') !== false) ? 'active' : '' ?>">
        <a href="<?= BASE_URL ?>modules/buku_besar/index.php"><i class="fa-solid fa-book me-2"></i>Audit Buku Besar</a>
    </li>
<?php endif; ?>
```

#### Langkah 3: Update Guard Middleware & Authorization Check
Pada file modul yang ingin diizinkan untuk diakses oleh role baru, tambahkan `'Auditor'` ke dalam fungsi `check_role()`:
```php
require_login();
check_role(['Gembala', 'Bendahara', 'Auditor']);
```

#### Langkah 4: Update Routing Index & Login Redirect
Buka [index.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/index.php) dan sesuaikan pengarahan awal jika role baru memerlukan halaman khusus:
```php
if ($user['role'] === 'Jemaat') {
    header('Location: ' . BASE_URL . 'modules/dashboard/transparansi.php');
} else {
    header('Location: ' . BASE_URL . 'modules/dashboard/index.php');
}
```

---

### 🚀 6.3 Langkah-Langkah Menambah Fitur Baru (Misal: Fitur 'Laporan Inventaris')

Jika Anda ingin membuat modul/fitur baru dari awal, ikuti panduan berikut:

1. **Buat Folder Modul Baru**:
   Buat folder baru di bawah `modules/`, contoh: `modules/inventaris/`.

2. **Buat File Utamanya (`index.php`)**:
   Struktur standar file modul baru:
   ```php
   <?php
   require_once __DIR__ . '/../../config/database.php';
   require_once __DIR__ . '/../../includes/auth.php';

   // 1. Authorization Guard
   require_login();
   check_role(['Gembala', 'Sekretaris']);

   // 2. Business Logic (Ambil Data DB)
   $pdo = get_db_connection();
   $stmt = $pdo->query("SELECT * FROM inventaris ORDER BY id DESC");
   $items = $stmt->fetchAll();

   // 3. Render Template Header & Sidebar
   $page_title = "Manajemen Inventaris";
   include_once __DIR__ . '/../../includes/header.php';
   include_once __DIR__ . '/../../includes/sidebar.php';
   ?>

   <!-- 4. HTML Content & UI Components -->
   <div class="container-fluid px-4 py-3">
       <h3 class="fw-bold"><i class="fa-solid fa-boxes-packing me-2"></i>Data Inventaris Gereja</h3>
       <!-- Bootstrap Table / Form Content Here -->
   </div>

   <?php
   // 5. Render Footer
   include_once __DIR__ . '/../../includes/footer.php';
   ?>
   ```

3. **Daftarkan Fitur ke Sidebar**:
   Tambahkan link ke [includes/sidebar.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/sidebar.php).

4. **Hubungkan dengan System Inbox (Notifikasi)**:
   Jika fitur baru memerlukan notifikasi otomatis saat ada perubahan data, panggil query insert ke `table inbox`:
   ```php
   $stmt = $pdo->prepare("INSERT INTO inbox (role_target, judul, pesan, link_referensi) VALUES (?, ?, ?, ?)");
   $stmt->execute(['Gembala', 'Inventaris Baru', 'Inventaris keyboard telah ditambahkan.', 'modules/inventaris/index.php']);
   ```

---

### 🎨 6.4 Dimana Layar UI/UX, Route, dan Business Logic Berada?

Untuk mempermudah navigasi pengkodean, berikut adalah *Map Lokasi Kode*:

#### 1. Lokasi UI/UX & Layouting
- **Global Header & Navigation Top**: [includes/header.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/header.php)
  - Tempat import CSS Bootstrap 5, FontAwesome, Google Fonts, dan Topbar profil.
- **Global Footer & JavaScript Assets**: [includes/footer.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/footer.php)
  - Tempat import JS Bootstrap Bundle, Chart.js, dan penutup tag HTML.
- **Dynamic Sidebar**: [includes/sidebar.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/sidebar.php)
  - Tempat komponen navigasi samping yang berubah secara dinamis sesuai role pengguna.
- **Views Per Modul**: Terletak pada file HTML/PHP di dalam masing-masing folder modul `modules/[nama_modul]/*.php`.

#### 2. Lokasi Routing (Pengaturan Alamat URL)
- Sistem ini menggunakan **Explicit Page-Based File Routing**.
- Nilai dasar URL diatur oleh konstanta `BASE_URL` pada [config/database.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/config/database.php):
  ```php
  define('BASE_URL', '/gbiprovisionms/');
  ```
- Contoh Pemetaan Route:
  - Form Login: `http://localhost/gbiprovisionms/auth/login.php`
  - Dashboard: `http://localhost/gbiprovisionms/modules/dashboard/index.php`
  - Input Transaksi: `http://localhost/gbiprovisionms/modules/transaksi/tambah.php`

#### 3. Lokasi Business Logic (Logika Bisnis & Pemrosesan Data)
- **Pemrosesan Form & Query SQL**: Terletak pada bagian atas file PHP sebelum baris `include_once 'includes/header.php'`.
- **Session & Authorization Guard Logic**: [includes/auth.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/includes/auth.php) (`require_login()`, `check_role()`, `set_flash_message()`).
- **Database Connection Helper**: [config/database.php](file:///Users/infomedia/belajar/project/faithly/gbiprovisionms/config/database.php) (`get_db_connection()`).

---

## 🛡️ 7. Penutup & Hak Cipta

Dokumentasi ini disusun sebagai acuan resmi bagi tim pengembang, auditor, dan pengurus gereja dalam mengoperasikan serta mengembangkan **GBI Provision Management System**.

Hak Cipta © 2026 **GBI Provision Management System**. Dikembangkan untuk mewujudkan transparansi dan akuntabilitas keuangan gereja.
