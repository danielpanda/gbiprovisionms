# Plan 2.2 Summary: Proposal Kegiatan, Upload Document & Local Inbox Module

## Work Delivered
- **`modules/proposal/index.php`**: Halaman peninjauan daftar proposal kegiatan dengan informasi status, estimasi biaya, dan tombol unduh dokumen proposal.
- **`modules/proposal/tambah.php`**: Form pengajuan proposal kegiatan oleh Sekretaris lengkap dengan sanitasi unggah dokumen (PDF/DOC/DOCX maks 5MB di `uploads/proposals/`) dan pemicu notifikasi otomatis ke Bendahara di tabel `inbox`.
- **`modules/inbox/index.php`**: Halaman Notifikasi Inbox internal yang menampilkan pesan sesuai `user_id_target` atau `role_target` dengan indikator status *Unread/Read*.
- **`modules/inbox/baca.php`**: Handler otomatis penandaan status `is_read = 1` dan pengarah ke tautan referensi pesan.

## Verification Output
- Proposal submission, document storage in `uploads/proposals/`, inbox injection, and inbox reader verified.
