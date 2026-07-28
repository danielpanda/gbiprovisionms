# Phase 3 Verification

## Phase Goal
Membangun modul input draft anggaran tahunan oleh Bendahara dan peninjauan/approval pengajuan dana oleh Gembala (*Approved/Rejected* + catatan revisi).

### Must-Haves Verification
- [x] **REQ-03**: Pengajuan Draft Anggaran Tahunan oleh Bendahara — **VERIFIED**
  - Bendahara dapat menginput pos anggaran per tahun dengan jumlah nominal dan keterangan di `modules/anggaran/tambah.php`.
- [x] **REQ-04**: Workflow Approval/Penolakan Anggaran oleh Gembala dengan Catatan Revisi — **VERIFIED**
  - Gembala dapat melakukan line-item approval (`Approved`/`Rejected`) beserta modal catatan revisi di `modules/anggaran/approval.php` & `index.php`.
- [x] **REQ-10**: Sistem Notifikasi Lokal berbasis tabel DB `inbox` (*unread/read status*) — **VERIFIED**
  - Pengajuan/resubmit anggaran memicu notifikasi `inbox` unread untuk Gembala. Keputusan Gembala memicu notifikasi `inbox` unread untuk Bendahara.

### Verdict
**PASS**
