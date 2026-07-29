# 📄 Product Requirement Document (PRD)
# GBI Provision Management System (GBI Provision MS)

> **Sistem Informasi Manajemen Kas & Transparansi Keuangan Gereja GBI**  
> *Versi Dokumen:* 1.0.0  
> *Status:* Released / Approved  
> *Tanggal:* 29 Juli 2026  
> *Pengembang:* GBI Provision Team  

---

## 📌 1. Pendahuluan & Ringkasan Produk

### 1.1 Visi & Tujuan Utama
[GBI Provision Management System](file:///e:/Project/faithly/gbiprovisionms/README.md) adalah aplikasi berbasis web yang dirancang khusus untuk mengelola kas dan akuntansi keuangan gereja secara akuntabel, efisien, dan transparan. 

Sistem ini menerapkan analogi **"Brankas Digital Ber-Kunci Ganda"** yang membagi wewenang dan pengawasan keuangan ke dalam 4 peran utama (**Gembala**, **Bendahara**, **Sekretaris**, dan **Jemaat**). Tujuan utamanya adalah eliminasi potensi selisih kas, otomatisasi pembukuan jurnal akuntansi, pencatatan proposal & anggaran tahunan, serta penyediaan transparansi kas publik yang dapat diakses oleh jemaat secara real-time.

### 1.2 Nilai Bisnis & Sasaran (Key Goals)
- 📊 **Otomatisasi Pembukuan Akuntansi:** Mengubah transaksi kas harian menjadi pencatatan Jurnal Umum (*Double-Entry Bookkeeping*) dan Laporan Buku Besar (*Running Balance*) secara otomatis tanpa input manual ganda.
- 🔒 **Akuntabilitas & Keamanan:** Pembagian peran (*Role-Based Access Control*) yang ketat dengan Session Guards dan validasi input berskala produksi.
- 💡 **Transparansi Jemaat:** Menyediakan Public Dashboard yang mem visualisasikan arus kas gereja secara agregat guna meningkatkan kepercayaan jemaat.
- 🌐 **Nol Biaya Operasional Hosting (Zero-Cost Hosting Ready):** Bebas dari dependensi framework berat atau API berbayar (seperti gateway SMS/Email), sehingga 100% kompatibel dipasang pada hosting gratisan seperti **InfinityFree**.

---

## 👥 2. Target Pengguna & Personas (User Roles)

Sistem mengidentifikasi 4 *actor* utama yang berinteraksi dengan aplikasi:

| Role | Kategori Access | Deskripsi Peran & Tanggung Jawab Utama |
|---|---|---|
| **Gembala** | Executive / Approver | Pengawas utama eksekutif. Memiliki hak peninjauan grafik analitik, persetujuan/penolakan draft anggaran tahunan, peninjauan jurnal & buku besar, serta memberikan tanggapan internal atas feedback jemaat. |
| **Bendahara** | Financial Admin / Operasional | Pengelola utama operasional keuangan. Berhak mencatat transaksi kas masuk/keluar, mengunggah bukti pembayaran, menyusun draft anggaran tahunan, mengelola jurnal umum & buku besar, serta membalas feedback jemaat. |
| **Sekretaris** | Administrative Staff | Pengelola data administrasi gereja. Berhak mengelola Master Data Jemaat (dengan validasi NIK unik 16 digit), mengajukan proposal kegiatan gereja beserta lampiran berkas dokumen, dan merespon feedback jemaat. |
| **Jemaat** | Public / Member User | Anggota jemaat gereja. Berhak mendaftar mandiri, melihat Public Dashboard Transparansi Kas (grafik agregat kas & pengeluaran), serta mengirim masukan/feedback pelayanan keuangan. |

---

## 🛠️ 3. Spesifikasi Arsitektur & Tech-Stack

### 3.1 Stack Teknologi
- **Backend Language:** PHP Native (Strict Clean Architecture, Session Guards, PDO Prepared Statements).
- **Database Engine:** MySQL / MariaDB (InnoDB Engine, Foreign Key Constraints).
- **Frontend & Styling:** HTML5, Vanilla CSS, Bootstrap 5 (v5.3.0), FontAwesome 6 CDN.
- **Client Analytics & Visualization:** Chart.js (v4.x CDN).
- **Routing Engine:** Explicit Page-Based Routing (Tanpa ketergantungan htaccess rewrite keras).

### 3.2 Topologi Struktur Direktori
Sistem diorganisasikan ke dalam modul-modul modular seperti tertera pada [README.md](file:///e:/Project/faithly/gbiprovisionms/README.md):
- [`auth/`](file:///e:/Project/faithly/gbiprovisionms/auth/): Autentikasi Login, Register Mandiri, dan Logout.
- [`config/`](file:///e:/Project/faithly/gbiprovisionms/config/): Konfigurasi PDO Database Connection & Global Constant `BASE_URL`.
- [`database/`](file:///e:/Project/faithly/gbiprovisionms/database/): DDL Skema (`schema.sql`), Seeders (`seeder.sql`), dan Consolidated Dump (`gbiprovisionms_full.sql`).
- [`includes/`](file:///e:/Project/faithly/gbiprovisionms/includes/): Reusable UI components & Auth Middleware (`auth.php`, `header.php`, `footer.php`, `sidebar.php`).
- [`modules/`](file:///e:/Project/faithly/gbiprovisionms/modules/): Business logic per area modul (`anggaran`, `buku_besar`, `dashboard`, `feedback`, `inbox`, `jemaat`, `jurnal`, `proposal`, `transaksi`).
- [`uploads/`](file:///e:/Project/faithly/gbiprovisionms/uploads/): Storage bukti transaksi dan file proposal kegiatan.

---

## 📑 4. Fitur Utama & Functional Requirements

### 4.1 Modul Autentikasi & Keamanan Sesi (`/auth`)
- **FR-AUTH-01 (Multi-Role Login):** Sistem menyediakan form login terpusat di [`auth/login.php`](file:///e:/Project/faithly/gbiprovisionms/auth/login.php) yang memverifikasi username, password hash, dan mengarahkan role ke dashboard sesuai perannya.
- **FR-AUTH-02 (Registrasi Mandiri Jemaat):** Calon jemaat dapat mendaftar mandiri via [`auth/register.php`](file:///e:/Project/faithly/gbiprovisionms/auth/register.php) dengan validasi NIK unik 16 digit.
- **FR-AUTH-03 (Session Guard & Role Middleware):** Fungsi `require_login()` dan `check_role()` di [`includes/auth.php`](file:///e:/Project/faithly/gbiprovisionms/includes/auth.php) secara otomatis mencegah akses unauthorized melalui URL injection.

### 4.2 Modul Executive & Public Dashboard (`/modules/dashboard`)
- **FR-DASH-01 (Executive Dashboard - Gembala & Bendahara):** Menampilkan ringkasan total kas masuk, kas keluar, dan saldo berjalan, dilengkapi Bar Chart tren bulanan serta Pie Chart distribusi pengeluaran. Mendukung filter rentang tanggal (custom date range & bulan/tahun).
- **FR-DASH-02 (Public Dashboard Transparansi Jemaat):** Menampilkan visualisasi agregat pengeluaran dan total saldo tanpa menampilkan rincian sensitif transaksi harian.

### 4.3 Modul Transaksi & Otomatisasi Pembukuan (`/modules/transaksi`, `/jurnal`, `/buku_besar`)
- **FR-TX-01 (Pencatatan Kas Masuk & Keluar):** Bendahara / Gembala dapat mencatat data transaksi kas mencakup nomor transaksi unik, tanggal, jenis kas (`Masuk`/`Keluar`), kategori pos, jumlah nominal, keterangan, dan upload lampiran bukti transfer/nota (JPG, PNG, PDF max 2MB).
- **FR-TX-02 (Otomatisasi Jurnal Umum Double-Entry):** Setiap transaksi kas yang disimpan akan secara otomatis menginsert entri berpasangan ke tabel `jurnal`:
  - *Kas Masuk:* Debet = Kas, Kredit = Kategori Pendapatan.
  - *Kas Keluar:* Debet = Kategori Beban, Kredit = Kas.
- **FR-TX-03 (Buku Besar & Running Balance):** Menyediakan laporan Buku Besar yang menghitung saldo berjalan secara real-time berdasarkan kronologi pencatatan jurnal.

### 4.4 Modul Perencanaan & Approval Anggaran Tahunan (`/modules/anggaran`)
- **FR-ANG-01 (Pengajuan Draft Anggaran):** Bendahara dapat menginput usulan pos anggaran tahunan dengan status awal `Pending`.
- **FR-ANG-02 (Approval / Revisi Gembala):** Gembala dapat meninjau, menyetujui (`Approved`), atau menolak (`Rejected`) beserta catatan revisi.
- **FR-ANG-03 (Resubmit Revisi):** Bendahara dapat memperbaiki nominal/keterangan pos anggaran yang ditolak dan mengajukan ulang.

### 4.5 Modul Master Data Jemaat (`/modules/jemaat`)
- **FR-JEM-01 (Manajemen Data Jemaat):** Sekretaris mengelola daftar data jemaat (NIK, Nama Lengkap, Nomor Telepon, Alamat, Status Jemaat). Validasi unik NIK diterapkan baik pada level frontend maupun database constraint.

### 4.6 Modul Proposal Kegiatan Gereja (`/modules/proposal`)
- **FR-PROP-01 (Pengajuan Proposal):** Sekretaris atau Bendahara dapat membuat pengajuan proposal kegiatan gereja dengan melampirkan berkas dokumen administrasi (PDF, DOC, DOCX max 5MB).

### 4.7 Modul Masukan & Feedback Jemaat (`/modules/feedback`)
- **FR-FDB-01 (Pengiriman Feedback Jemaat):** Jemaat dapat memberikan masukan pelayanan keuangan secara langsung dari dashboard jemaat.
- **FR-FDB-02 (Tanggapan Internal Pengurus):** Gembala, Bendahara, atau Sekretaris dapat memberikan tanggapan resmi internal yang dapat dibaca kembali oleh jemaat pengirim.

### 4.8 Modul Internal Notification System (`/modules/inbox`)
- **FR-NBX-01 (Database-Driven Inbox Notification):** Notifikasi sistem secara otomatis ter trigger dan disimpan ke tabel `inbox` saat terjadi aksi krusial (misal: pengajuan anggaran baru, approval/rejection anggaran, proposal baru, atau tanggapan feedback). Notifikasi dialamatkan ke `role_target` atau `user_id_target`.

---

## 🗄️ 5. Skema & Model Data (Database Entity Relationship)

Sebagaimana didefinisikan dalam [`database/schema.sql`](file:///e:/Project/faithly/gbiprovisionms/database/schema.sql), sistem menggunakan 8 tabel relasional utama dengan engine **InnoDB**:

```mermaid
erDiagram
    users ||--o{ jemaat : "memiliki profil"
    users ||--o{ anggaran : "dibuat / disetujui"
    users ||--o{ transaksi : "dicatat"
    users ||--o{ proposal_kegiatan : "diajukan"
    users ||--o{ inbox : "menerima notif"
    users ||--o{ feedback : "ditanggapi"
    jemaat ||--o{ feedback : "mengirim"
    transaksi ||--o{ jurnal : "menghasilkan"

    users {
        int id PK
        string username UK
        string password
        enum role
        datetime created_at
    }

    jemaat {
        int id PK
        string nik UK
        string nama_lengkap
        string no_telepon
        text alamat
        string status_jemaat
        int user_id FK
        datetime created_at
    }

    anggaran {
        int id PK
        int tahun
        string nama_pos
        decimal jumlah_anggaran
        text keterangan
        enum status_approval
        text catatan_revisi
        int created_by FK
        int approved_by FK
        datetime updated_at
    }

    transaksi {
        int id PK
        string no_transaksi UK
        date tanggal
        enum jenis_kas
        string kategori
        decimal jumlah
        string bukti_lampiran
        text keterangan
        int created_by FK
        datetime created_at
    }

    jurnal {
        int id PK
        int transaksi_id FK
        date tanggal
        string akun
        decimal debet
        decimal kredit
        text keterangan
    }

    proposal_kegiatan {
        int id PK
        string judul_kegiatan
        date tanggal_pelaksanaan
        decimal estimasi_biaya
        string file_proposal
        enum status
        int created_by FK
        datetime created_at
    }

    feedback {
        int id PK
        int jemaat_id FK
        text isi_masukan
        datetime tanggal
        string status_tanggapan
        text tanggapan_internal
        int responded_by FK
        datetime responded_at
    }

    inbox {
        int id PK
        int user_id_target FK
        enum role_target
        string judul
        text pesan
        string link_referensi
        boolean is_read
        datetime created_at
    }
```

---

## 🔒 6. Persyaratan Non-Fungsional (Non-Functional Requirements)

### 6.1 Keamanan (Security Standards)
- **NFR-SEC-01 (SQL Injection Protection):** Seluruh query database wajib menggunakan PDO Prepared Statements dengan parameter binding (`$pdo->prepare()`).
- **NFR-SEC-02 (Cross-Site Scripting / XSS Prevention):** Seluruh variabel yang ditampilkan ke antarmuka HTML harus dibungkus dengan sanitasi `htmlspecialchars()`.
- **NFR-SEC-03 (Password Hashing):** Penyimpanan kata sandi menggunakan pustaka bawaan `password_hash()` (Bcrypt).
- **NFR-SEC-04 (File Upload Validation):** Pembatasan tipe file (JPG, PNG, PDF untuk bukti kas; PDF, DOC, DOCX untuk proposal) serta batasan ukuran file maksimum (2MB dan 5MB).

### 6.2 Performa & Portabilitas Hosting (Performance & Compatibility)
- **NFR-PERF-01 (Lightweight Codebase):** Tanpa dependensi composer heavy framework agar proses eksekusi page rendering di bawah 200ms.
- **NFR-PERF-02 (InfinityFree Shared Hosting Ready):** Struktur halaman menggunakan *Explicit Page Routing* tanpa mengandalkan pengubahan aturan rewrite `.htaccess` yang sering kali dibatasi pada web hosting gratis.

### 6.3 Antarmuka & Usability (UI/UX)
- **NFR-UI-01 (Responsive Grid):** Menggunakan framework Bootstrap 5 sehingga seluruh layout (Dashboard, Table Data, Form Modal) bersifat responsif pada perangkat desktop, tablet, dan smartphone.
- **NFR-UI-02 (Visual Feedback):** Setiap aksi pengguna (simpan data, gagal login, persetujuan anggaran) menampilkan pesan notifikasi visual (*Flash Alert*).

---

## 🚀 7. Matriks Pengujian & Acceptance Criteria

| Fitur / Scenario | Langkah Pengujian (Acceptance Steps) | Kriteria Kelulusan (Expected Result) |
|---|---|---|
| **Login Multi-Role** | Login dengan akun `gembala`, `bendahara`, `sekretaris`, `jemaat1`. | Setiap role diarahkan ke menu & dashboard yang sesuai dengan wewenang hak aksesnya. |
| **Input Kas & Auto Jurnal** | Bendahara menginput kas masuk nominal Rp 1.000.000 + upload bukti nota. | Data transaksi tersimpan, file ter-upload di `/uploads/bukti_transaksi/`, dan 2 entri debet-kredit otomatis terbentuk di tabel `jurnal`. |
| **Approval Anggaran** | Gembala membuka pos anggaran status `Pending`, lalu memilih Approve / Reject. | Status anggaran berubah menjadi `Approved`/`Rejected`, dan notifikasi inbox otomatis masuk ke akun Bendahara. |
| **Validasi NIK Jemaat** | Sekretaris menginput jemaat baru dengan NIK yang sudah terdaftar. | Sistem menolak input dan menampilkan pesan peringatan NIK duplikat. |
| **Transparansi Jemaat** | Jemaat mengakses Public Dashboard. | Jemaat melihat grafik ringkasan agregat kas dan dapat mengirimkan form feedback. |

---

## 📌 8. Kesimpulan & Penutup

Dokumen PRD ini menjadi acuan resmi pengembangan, pemeliharaan, serta pengujian sistem **GBI Provision Management System**. Dengan kombinasi arsitektur PHP Native PDO yang bersih, otomatisasi pembukuan *Double-Entry*, dan sistem notifikasi lokal, aplikasi ini siap dioperasikan baik pada lingkungan server lokal (XAMPP/Laragon) maupun produksi hosting gratisan (InfinityFree).
