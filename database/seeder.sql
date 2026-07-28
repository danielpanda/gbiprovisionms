-- GBI Provision Management System (gbiprovisionms)
-- Test Data Seeder
-- Default Password for all seeded users: password123

INSERT INTO users (id, username, password, role) VALUES
(1, 'gembala', '$2y$10$4uB2Z3kX4lY5mN6oP7qR8uS9tU0vW1xY2zA3bC4dE5fG6hI7jK8lM', 'Gembala'),
(2, 'bendahara', '$2y$10$4uB2Z3kX4lY5mN6oP7qR8uS9tU0vW1xY2zA3bC4dE5fG6hI7jK8lM', 'Bendahara'),
(3, 'sekretaris', '$2y$10$4uB2Z3kX4lY5mN6oP7qR8uS9tU0vW1xY2zA3bC4dE5fG6hI7jK8lM', 'Sekretaris'),
(4, 'jemaat1', '$2y$10$4uB2Z3kX4lY5mN6oP7qR8uS9tU0vW1xY2zA3bC4dE5fG6hI7jK8lM', 'Jemaat')
ON DUPLICATE KEY UPDATE username=VALUES(username);

INSERT INTO jemaat (id, nik, nama_lengkap, no_telepon, alamat, status_jemaat, user_id) VALUES
(1, '3171012345670001', 'Budi Santoso', '081234567890', 'Jl. Merdeka No. 10, Jakarta', 'Aktif', 4)
ON DUPLICATE KEY UPDATE nik=VALUES(nik);

INSERT INTO inbox (user_id_target, role_target, judul, pesan, link_referensi, is_read) VALUES
(NULL, 'Gembala', 'Selamat Datang di GBI Provision MS', 'Sistem Manajemen Kas Gereja siap digunakan.', NULL, 0);
