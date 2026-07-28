-- GBI Provision Management System (gbiprovisionms)
-- Database Schema DDL

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Gembala', 'Bendahara', 'Sekretaris', 'Jemaat') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jemaat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20),
    alamat TEXT,
    status_jemaat VARCHAR(30) DEFAULT 'Aktif',
    user_id INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS anggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun INT NOT NULL,
    nama_pos VARCHAR(100) NOT NULL,
    jumlah_anggaran DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    keterangan TEXT,
    status_approval ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    catatan_revisi TEXT,
    created_by INT NULL,
    approved_by INT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(50) NOT NULL UNIQUE,
    tanggal DATE NOT NULL,
    jenis_kas ENUM('Masuk', 'Keluar') NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    bukti_lampiran VARCHAR(255),
    keterangan TEXT,
    created_by INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS proposal_kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul_kegiatan VARCHAR(150) NOT NULL,
    tanggal_pelaksanaan DATE NOT NULL,
    estimasi_biaya DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    file_proposal VARCHAR(255),
    status ENUM('Draft', 'Submitted', 'Verified') DEFAULT 'Draft',
    created_by INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS inbox (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id_target INT NULL,
    role_target ENUM('Gembala', 'Bendahara', 'Sekretaris', 'Jemaat') NULL,
    judul VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    link_referensi VARCHAR(255),
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id_target) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jemaat_id INT NULL,
    isi_masukan TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    status_tanggapan VARCHAR(50) DEFAULT 'Pending',
    tanggapan_internal TEXT NULL,
    responded_by INT NULL,
    responded_at DATETIME NULL,
    FOREIGN KEY (jemaat_id) REFERENCES jemaat(id) ON DELETE SET NULL,
    FOREIGN KEY (responded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS jurnal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NULL,
    tanggal DATE NOT NULL,
    akun VARCHAR(100) NOT NULL,
    debet DECIMAL(15,2) DEFAULT 0.00,
    kredit DECIMAL(15,2) DEFAULT 0.00,
    keterangan TEXT,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
