# Phase 5 Technical Research: Dashboard Executive, Transparansi Kas Jemaat, Feedback & Integration Polish

## 1. Overview & Requirements
Phase 5 completes the core deliverables of the GBI Provision Management System (gbiprovisionms):
- **REQ-08**: Dashboard Eksekutif Tren Keuangan (Gembala & Bendahara) dengan Filter Periode (Bulan/Tahun, Custom Date) & Jenis Kas.
- **REQ-09**: Public Dashboard Transparansi Kas khusus untuk user `Jemaat` yang sudah login.
- **REQ-11**: Fitur Input Feedback/Masukan Pelayanan Keuangan oleh Jemaat/Gembala beserta Kolom Balasan/Tanggapan Internal oleh Bendahara/Gembala.
- **Integration Polish**: Consolidate DDL/Seeder `database/gbiprovisionms_full.sql` and InfinityFree deployment documentation (`README.md`).

## 2. Technical Architecture & Component Breakdown

### A. Chart.js & Executive Dashboard Analytics
- **Library**: Chart.js 4.x via CDN loaded in `includes/footer.php` or dashboard page.
- **Data Source**: Aggregated queries against `transaksi` table.
- **SQL Aggregations**:
  - *Monthly Cashflow*:
    ```sql
    SELECT 
      MONTH(tanggal) AS bulan,
      SUM(CASE WHEN jenis_kas = 'Masuk' THEN jumlah ELSE 0 END) AS total_masuk,
      SUM(CASE WHEN jenis_kas = 'Keluar' THEN jumlah ELSE 0 END) AS total_keluar
    FROM transaksi
    WHERE YEAR(tanggal) = :tahun
    GROUP BY MONTH(tanggal)
    ORDER BY bulan ASC;
    ```
  - *Category Breakdown (Income & Expense)*:
    ```sql
    SELECT kategori, SUM(jumlah) AS total 
    FROM transaksi 
    WHERE jenis_kas = :jenis_kas AND (tanggal BETWEEN :start_date AND :end_date)
    GROUP BY kategori;
    ```
- **Filter Parameters**: `tahun` (default: current year), `start_date`, `end_date`, `kategori`.

### B. Public Transparansi Dashboard (Logged-in Jemaat)
- **Target User**: Role `Jemaat`.
- **View Location**: `modules/dashboard/jemaat.php` or `modules/transparansi/index.php`.
- **Privacy & Security**: Only aggregate metrics (Total Saldo, Total Penerimaan Persembahan/Donasi per Kategori, Total Pengeluaran Pelayanan) and monthly visual trends are displayed. Individual transaction items or donor identities are NOT exposed.

### C. Feedback System with Internal Response
- **Schema Update for `feedback` Table**:
  ```sql
  ALTER TABLE feedback 
  ADD COLUMN IF NOT EXISTS tanggapan_internal TEXT NULL AFTER isi_masukan,
  ADD COLUMN IF NOT EXISTS responded_by INT NULL AFTER tanggapan_internal,
  ADD COLUMN IF NOT EXISTS responded_at DATETIME NULL AFTER responded_by,
  ADD CONSTRAINT fk_feedback_responded_by FOREIGN KEY (responded_by) REFERENCES users(id) ON DELETE SET NULL;
  ```
- **Workflow**:
  1. Jemaat / Gembala submits feedback via `modules/feedback/index.php` or `modules/feedback/kirim.php`.
  2. An unread inbox notification is created for `role_target = 'Bendahara'` & `role_target = 'Gembala'`.
  3. Bendahara / Gembala responds to the feedback, changing `status_tanggapan` from `'Pending'` to `'Responded'`.
  4. An unread inbox notification with the response summary is created for the Jemaat (`user_id_target`).

### D. Deployment Polish & InfinityFree Readiness
- **Database Dump**: Complete DDL and initial seeder script saved at `database/gbiprovisionms_full.sql`.
- **Database Config**: Ensure `config/database.php` gracefully handles PDO connection fallbacks and handles InfinityFree database credentials.
- **Documentation**: Comprehensive deployment guide `README.md` detailing InfinityFree setup, phpMyAdmin import, file upload permissions, and test accounts.

## 3. Risk Assessment & Mitigations
- ⚠️ **InfinityFree Script Limits**: Avoid heavy client-side chart re-renders; prepare JSON data server-side using `json_encode()` in PHP.
- ⚠️ **Foreign Key Constraints**: Ensure `ALTER TABLE feedback` handles potential missing FK safely across different MySQL versions.
