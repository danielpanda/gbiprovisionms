# ROADMAP.md

> **Current Phase**: Phase 3: Perencanaan Anggaran & Approval Workflow (Bendahara & Gembala)
> **Milestone**: v1.0

## Must-Haves (from SPEC)
- [x] System Authentication & Role-Based Access Control (Gembala, Bendahara, Sekretaris, Jemaat)
- [x] Master Data Jemaat dengan validasi unik NIK
- [ ] Budget Planning & Approval Workflow (Gembala > Threshold)
- [ ] Transaksi Kas Masuk/Keluar + Upload Bukti + Jurnal Umum & Buku Besar
- [x] Pengajuan Proposal Kegiatan oleh Sekretaris
- [x] System Notifikasi Inbox Lokal (`table inbox`)
- [ ] Public Dashboard Transparansi Kas & Executive Dashboard
- [ ] Fitur Feedback Pelayanan Keuangan

## Phases

### Phase 1: Foundation, Schema Database & System Auth
**Status**: ✅ Complete  
**Objective**: Menyiapkan struktur arsitektur dasar PHP Native, skema database MySQL lengkap, koneksi PDO/DB, utilitas session & helper, serta modul login multi-role & registrasi mandiri Jemaat.  
**Requirements**: REQ-01

### Phase 2: Master Data Jemaat & Proposal Kegiatan (Sekretaris)
**Status**: ✅ Complete  
**Objective**: Mengimplementasikan fitur CRUD data jemaat dengan validasi NIK unik dan fitur pengajuan proposal kegiatan beserta pengunggahan dokumen administrasi.  
**Requirements**: REQ-02, REQ-07, REQ-10

### Phase 3: Perencanaan Anggaran & Approval Workflow (Bendahara & Gembala)
**Status**: ⬜ Not Started  
**Objective**: Membangun modul input draft anggaran tahunan oleh Bendahara dan peninjauan/approval pengajuan dana oleh Gembala (*Approved/Rejected* + catatan revisi).  
**Requirements**: REQ-03, REQ-04, REQ-10

### Phase 4: Transaksi Kas, Upload Bukti, Jurnal & Buku Besar (Bendahara)
**Status**: ⬜ Not Started  
**Objective**: Mengimplementasikan pencatatan transaksi kas masuk & keluar, upload bukti fisik/transfer, pembaruan jurnal umum, buku besar, serta kalkulasi saldo kas real-time.  
**Requirements**: REQ-05, REQ-06, REQ-10

### Phase 5: Dashboard Executive, Transparansi Kas Jemaat, Feedback & Integration Polish
**Status**: ⬜ Not Started  
**Objective**: Membangun Executive Dashboard (tren & filter kas) untuk Gembala/Bendahara, Public Dashboard transparansi untuk Jemaat, sistem feedback, serta penyelarasan UI Bootstrap 5 & kesiapan deploy InfinityFree.  
**Requirements**: REQ-08, REQ-09, REQ-11
