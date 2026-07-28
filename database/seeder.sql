-- GBI Provision Management System (gbiprovisionms)
-- Test Data Seeder
-- Default Password for all seeded users: password123

INSERT INTO users (id, username, password, role) VALUES
(1, 'gembala', '$2y$10$8juYL8cWJLZS72f3MvNxIOFoIy9f5l4Mf5y5nvbSX1WvkznDNLy5K', 'Gembala'),
(2, 'bendahara', '$2y$10$8juYL8cWJLZS72f3MvNxIOFoIy9f5l4Mf5y5nvbSX1WvkznDNLy5K', 'Bendahara'),
(3, 'sekretaris', '$2y$10$8juYL8cWJLZS72f3MvNxIOFoIy9f5l4Mf5y5nvbSX1WvkznDNLy5K', 'Sekretaris'),
(4, 'jemaat1', '$2y$10$8juYL8cWJLZS72f3MvNxIOFoIy9f5l4Mf5y5nvbSX1WvkznDNLy5K', 'Jemaat')
ON DUPLICATE KEY UPDATE username=VALUES(username), password=VALUES(password);

INSERT INTO jemaat (id, nik, nama_lengkap, no_telepon, alamat, status_jemaat, user_id) VALUES
(1, '3171012345670001', 'Budi Santoso', '081234567890', 'Jl. Merdeka No. 10, Jakarta', 'Aktif', 4)
ON DUPLICATE KEY UPDATE nik=VALUES(nik);

INSERT INTO inbox (user_id_target, role_target, judul, pesan, link_referensi, is_read) VALUES
(NULL, 'Gembala', 'Selamat Datang di GBI Provision MS', 'Sistem Manajemen Kas Gereja siap digunakan.', NULL, 0);

INSERT INTO feedback (id, jemaat_id, isi_masukan, tanggal, status_tanggapan, tanggapan_internal, responded_by, responded_at) VALUES
(1, 1, 'Mohon rincian penggunaan dana diakonia sosial bulanan dapat dipublikasikan di papan pengumuman gereja.', NOW(), 'Responded', 'Terima kasih Budi. Rincian dana diakonia kini sudah dapat dilihat secara real-time pada menu Transparansi Kas Jemaat.', 2, NOW()),
(2, 1, 'Apakah jemaat bisa menyalurkan persembahan kasih pembangunan melalui transfer bank terpisah?', NOW(), 'Pending', NULL, NULL, NULL)
ON DUPLICATE KEY UPDATE status_tanggapan=VALUES(status_tanggapan);
