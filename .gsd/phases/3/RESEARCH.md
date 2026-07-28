# Phase 3 Research & Technical Specification

## Objective
Persiapan teknis untuk Modul Perencanaan Anggaran Tahunan dan Workflow Approval (Bendahara & Gembala) dengan notifikasi inbox internal.

## User Roles & Capabilities
1. **Bendahara**:
   - Dapat melihat seluruh daftar anggaran tahunan.
   - Dapat menambah pos anggaran baru (`status_approval = 'Pending'`).
   - Dapat mengedit & merevisi pos anggaran yang berstatus `Pending` atau `Rejected`.
   - Mengedit pos `Rejected` dan mengirim ulang (*resubmit*) akan meriset status kembali menjadi `Pending`.
   - Dapat menghapus pos anggaran yang belum di-approve.
2. **Gembala**:
   - Dapat melihat seluruh daftar anggaran tahunan beserta status approval.
   - Dapat menyetujui (*Approve*) atau menolak (*Reject*) item pos anggaran per baris (*Line-Item Approval*).
   - Wajib memasukkan catatan revisi apabila menolak (*Reject*) item pos anggaran.

## Database & Schema Mapping
- **Tabel `anggaran`**:
  - `id` (INT PK AUTO_INCREMENT)
  - `tahun` (INT)
  - `nama_pos` (VARCHAR 100)
  - `jumlah_anggaran` (DECIMAL 15,2)
  - `keterangan` (TEXT)
  - `status_approval` (ENUM: 'Pending', 'Approved', 'Rejected')
  - `catatan_revisi` (TEXT)
  - `created_by` (INT FK -> users.id)
  - `approved_by` (INT FK -> users.id)
  - `updated_at` (DATETIME)
- **Tabel `inbox`**:
  - `user_id_target` (INT FK -> users.id, NULLable)
  - `role_target` (ENUM: 'Gembala', 'Bendahara', 'Sekretaris', 'Jemaat')
  - `judul` (VARCHAR 150)
  - `pesan` (TEXT)
  - `link_referensi` (VARCHAR 255)
  - `is_read` (TINYINT 1 DEFAULT 0)

## Security & Access Control
- Penggunaan `check_access(['Bendahara', 'Gembala'])` untuk memastikan pembatasan akses modul.
- Sanitasi input form (`htmlspecialchars`, `filter_var`, `floatval`) dan `PDO` prepared statements.
- Session CSRF / validation untuk form mutasi data.
