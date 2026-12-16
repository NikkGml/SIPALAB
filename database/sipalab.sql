-- Skema & Data Awal SIPALAB (Sistem Informasi Peminjaman Alat Laboratorium)
-- Kompatibel untuk referensi MySQL & inisialisasi SQLite

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin'
);

CREATE TABLE IF NOT EXISTS kategori (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

CREATE TABLE IF NOT EXISTS alat (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kode_alat VARCHAR(30) NOT NULL UNIQUE,
    nama_alat VARCHAR(120) NOT NULL,
    kategori_id INTEGER NOT NULL,
    stok_total INTEGER NOT NULL DEFAULT 0,
    stok_tersedia INTEGER NOT NULL DEFAULT 0,
    kondisi VARCHAR(30) NOT NULL DEFAULT 'Baik',
    lokasi VARCHAR(100) DEFAULT 'Lab Utama',
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

CREATE TABLE IF NOT EXISTS peminjam (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nis_nip VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas_jabatan VARCHAR(60) NOT NULL,
    no_hp VARCHAR(25) DEFAULT '-'
);

CREATE TABLE IF NOT EXISTS peminjaman (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kode_pinjam VARCHAR(30) NOT NULL UNIQUE,
    peminjam_id INTEGER NOT NULL,
    alat_id INTEGER NOT NULL,
    jumlah INTEGER NOT NULL DEFAULT 1,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali_rencana DATE NOT NULL,
    tanggal_kembali_aktual DATE DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Dipinjam',
    catatan TEXT,
    FOREIGN KEY (peminjam_id) REFERENCES peminjam(id),
    FOREIGN KEY (alat_id) REFERENCES alat(id)
);
