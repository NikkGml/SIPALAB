CREATE DATABASE IF NOT EXISTS sipalab;
USE sipalab;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kategori_alat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(50) UNIQUE NOT NULL,
    deskripsi VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS alat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_alat VARCHAR(20) UNIQUE NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    kategori_id INT NOT NULL,
    kondisi ENUM('baik','rusak ringan','rusak berat') NOT NULL DEFAULT 'baik',
    jumlah_stok INT NOT NULL DEFAULT 1,
    gambar_alat VARCHAR(255) NULL,
    deskripsi TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_alat(id)
);

CREATE TABLE IF NOT EXISTS peminjam (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nis_nip VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kelas_jabatan VARCHAR(50) NOT NULL,
    no_hp VARCHAR(15) NULL
);

CREATE TABLE IF NOT EXISTS peminjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    peminjam_id INT NOT NULL,
    user_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali_rencana DATE NOT NULL,
    tanggal_kembali_aktual DATE NULL,
    status ENUM('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam',
    FOREIGN KEY (peminjam_id) REFERENCES peminjam(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS detail_peminjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    peminjaman_id INT NOT NULL,
    alat_id INT NOT NULL,
    jumlah INT NOT NULL,
    kondisi_saat_kembali ENUM('baik','rusak ringan','rusak berat') NULL,
    FOREIGN KEY (peminjaman_id) REFERENCES peminjaman(id),
    FOREIGN KEY (alat_id) REFERENCES alat(id)
);

-- Akun default untuk login:
INSERT INTO users (username, password, nama_lengkap, role)
VALUES
('admin', '$2y$10$ZC4MdbV.V2bHkVvU2xWfCeN2L0cD7kz7lP9Q0V1e2Lwz0u7k3iA3i', 'Administrator', 'admin'),
('petugas', '$2y$10$8CAXZ/qZFn13Chy7KImjuuui9cyEX31IdXjpeRDLyPKz/KwdBDJNS', 'Petugas Lab', 'petugas')
ON DUPLICATE KEY UPDATE nama_lengkap = VALUES(nama_lengkap), role = VALUES(role);

-- Keterangan Akun Default:
-- 1. Administrator : username 'admin'   | password 'admin123'   | role 'admin'
-- 2. Petugas Lab   : username 'petugas' | password 'petugas123' | role 'petugas'

-- Data Dummy Kategori Alat:
INSERT INTO kategori_alat (id, nama_kategori, deskripsi) VALUES
(1, 'Multimedia', 'Peralatan presentasi dan multimedia'),
(2, 'Perangkat Input', 'Keyboard, mouse, drawing pad, dan perangkat masukan'),
(3, 'Jaringan', 'Router, switch, access point, dan perangkat LAN'),
(4, 'Kabel', 'Kabel data, HDMI, LAN, dan konektor pendukung'),
(5, 'Perangkat Audio', 'Headset, mikrofon, dan speaker laboratorium')
ON DUPLICATE KEY UPDATE nama_kategori = VALUES(nama_kategori), deskripsi = VALUES(deskripsi);

-- Data Dummy Alat Laboratorium:
INSERT INTO alat (id, kode_alat, nama_alat, kategori_id, kondisi, jumlah_stok, gambar_alat, deskripsi) VALUES
(1, 'ALT001', 'Proyektor Epson', 1, 'baik', 2, 'assets/images/alat/proyektor_epson.jpg', 'Proyektor ruang lab komputer'),
(2, 'ALT002', 'Keyboard Logitech', 2, 'baik', 10, 'assets/images/alat/keyboard_logitech.jpg', 'Keyboard kabel USB standar lab'),
(3, 'ALT003', 'Mouse Logitech', 2, 'baik', 10, 'assets/images/alat/mouse_logitech.jpg', 'Mouse optik USB lab'),
(4, 'ALT004', 'Router TP-Link ROG', 3, 'baik', 3, 'assets/images/alat/router_rog.jpg', 'Router wireless untuk praktikum jaringan'),
(5, 'ALT005', 'Kabel HDMI', 4, 'baik', 5, 'assets/images/alat/kabel_hdmi.jpg', 'Kabel HDMI 1.5 meter'),
(6, 'ALT006', 'Headset', 5, 'baik', 8, 'assets/images/alat/headset.jpg', 'Headset audio untuk lab multimedia'),
(7, 'ALT007', 'Webcam Logitech HD', 1, 'baik', 6, 'assets/images/alat/webcam.jpg', 'Webcam Full HD 1080p dengan mikrofon internal'),
(8, 'ALT008', 'Switch Hub 8-Port TP-Link', 3, 'baik', 4, 'assets/images/alat/switch_hub.jpg', 'Switch unmanaged 8 port Gigabit Ethernet')
ON DUPLICATE KEY UPDATE nama_alat = VALUES(nama_alat), jumlah_stok = VALUES(jumlah_stok);

-- Data Dummy Peminjam (Siswa Kelas XI RPL 2):
INSERT INTO peminjam (id, nis_nip, nama, kelas_jabatan, no_hp) VALUES
(1, '12001', 'Afa El Yuma Pratama', 'XI RPL 2', '081234567801'),
(2, '12002', 'Ahmad Subhan Zaki', 'XI RPL 2', '081234567802'),
(3, '12004', 'Amelia Putri Roshida', 'XI RPL 2', '085712345604'),
(4, '12007', 'Arkana Esa Dewa', 'XI RPL 2', '085812345607'),
(5, '12009', 'Aura Bunga Savania', 'XI RPL 2', '087812345609'),
(6, '12013', 'Fadhil Akbar Hermansyah', 'XI RPL 2', '082112345613'),
(7, '12019', 'Indi Agri Faresa', 'XI RPL 2', '089612345619'),
(8, '12022', 'Kesya Dwi Oktaviola', 'XI RPL 2', '085212345622'),
(9, '12026', 'Muhammad Mubarok', 'XI RPL 2', '081312345626'),
(10, '12031', 'Raihan Adian Tamaami', 'XI RPL 2', '087712345631')
ON DUPLICATE KEY UPDATE nama = VALUES(nama), kelas_jabatan = VALUES(kelas_jabatan), no_hp = VALUES(no_hp);



