-- =============================================
-- DATABASE: db_portofolio_reva
-- =============================================

CREATE DATABASE IF NOT EXISTS db_portofolio_reva CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_portofolio_reva;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    role ENUM('admin','user') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: jenis (Level - TK, SD, SMP, dst)
CREATE TABLE IF NOT EXISTS jenis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: produk (Studies)
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    idlevel INT NOT NULL,
    keterangan TEXT,
    tahun_lulus YEAR,
    foto_sekolah VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idlevel) REFERENCES jenis(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- DEFAULT DATA
-- =============================================

-- Admin default (password: admin123)
INSERT INTO admin (username, password, nama, role) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin');

-- Users default (password: user123)
INSERT INTO users (username, password, nama, email, role) VALUES
('reva', MD5('user123'), 'Revana Putri Cahya Rani', 'revanaputricahyarani@email.com', 'user');

-- Jenis (Level) data
INSERT INTO jenis (nama) VALUES
('TK RA NURUL ILMI'),
('SDN SUKAMAJU 03'),
('SMP BAKTI JAYA'),
('SMK MOTIVASI INSANI'),
('S1 SISTEM INFORMASI'),
('STT TERPADU NURUL FIKRI');

-- Produk (Studies) data
INSERT INTO produk (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES
('TK RA Nurul Ilmi', 1, 'Taman Kanak-kanak Nurul Ilmi.', 2012, 'img1.jpg'),
('SDN Sukamaju 03', 2, 'Sekolah Dasar Negeri Sukamaju 03.', 2018, 'img2.jpg'),
('SMP Bakti Jaya', 3, 'Sekolah Menengah Pertama Bakti Jaya.', 2021, 'img3.jpg'),
('SMAK Motivasi Insani', 4, 'Sekolah Menengah Kejuruan, jurusan Akuntansi.', 2025, 'img4.jpg'),
('STT Terpadu Nurul Fikri', 6, 'Program Studi Sistem Informasi, STT Terpadu Nurul Fikri.', 2029, 'img5.jpg');
