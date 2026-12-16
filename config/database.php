<?php
/**
 * Konfigurasi Database SIPALAB
 * Menggunakan SQLite agar database ikut di dalam repository dan langsung berjalan di Vercel maupun localhost.
 */

define('BASE_PATH', dirname(__DIR__));
define('DB_SEED_FILE', BASE_PATH . '/database/sipalab.sqlite');

function get_db_path(): string
{
    $isVercel = getenv('VERCEL') || getenv('VERCEL_ENV') || is_dir('/var/task');
    if ($isVercel) {
        return '/tmp/sipalab.sqlite';
    }
    return DB_SEED_FILE;
}

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dbPath = get_db_path();
    $isNew = !file_exists($dbPath) || filesize($dbPath) === 0;

    // Jika di Vercel dan /tmp/sipalab.sqlite belum ada, salin dari repo jika tersedia
    if ($dbPath !== DB_SEED_FILE && $isNew && file_exists(DB_SEED_FILE) && filesize(DB_SEED_FILE) > 0) {
        @copy(DB_SEED_FILE, $dbPath);
        $isNew = !file_exists($dbPath) || filesize($dbPath) === 0;
    }

    $dir = dirname($dbPath);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    // Pastikan tabel & data awal tersedia
    $check = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetch();
    if (!$check) {
        init_database($pdo);
    }

    return $pdo;
}

function init_database(PDO $pdo): void
{
    $schemaSql = file_get_contents(BASE_PATH . '/database/sipalab.sql');
    if ($schemaSql !== false) {
        $pdo->exec($schemaSql);
    }

    // Seed users (password: admin123)
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', $hash, 'Petugas Laboratorium', 'admin']);
    $stmt->execute(['laboran', $hash, 'Budi Santoso, S.Pd', 'laboran']);

    // Seed kategori
    $kategori = [
        ['Alat Optik & Mikroskop', 'Mikroskop, lup, prisma, dan lensa optik'],
        ['Alat Ukur & Timbangan', 'Neraca analitik, jangka sorong, mikrometer, multimeter'],
        ['Alat Gelas & Kimia', 'Erlenmeyer, gelas ukur, buret, tabung reaksi'],
        ['Elektronika & IoT', 'Osiloskop, power supply, Arduino kit, sensor'],
    ];
    $stmtKat = $pdo->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
    foreach ($kategori as $k) {
        $stmtKat->execute($k);
    }

    // Seed alat
    $alat = [
        ['ALT-001', 'Mikroskop Binokuler Olympus', 1, 10, 8, 'Baik', 'Rak A1 - Lab Biologi'],
        ['ALT-002', 'Neraca Analitik Digital 0.01g', 2, 5, 4, 'Baik', 'Rak B2 - Lab Kimia'],
        ['ALT-003', 'Gelas Ukur Pyrex 250ml', 3, 24, 20, 'Baik', 'Lemari Kaca C1'],
        ['ALT-004', 'Multimeter Digital Fluke', 2, 12, 10, 'Baik', 'Rak D1 - Lab Fisika'],
        ['ALT-005', 'Osiloskop Digital 2-Channel', 4, 4, 3, 'Baik', 'Meja Praktikum E2'],
        ['ALT-006', 'Erlenmeyer 500ml', 3, 18, 18, 'Baik', 'Lemari Kaca C2'],
        ['ALT-007', 'Arduino Uno Starter Kit', 4, 15, 13, 'Baik', 'Rak D3 - Lab Komputer/IoT'],
        ['ALT-008', 'Jangka Sorong Ketelitian 0.02mm', 2, 20, 20, 'Perlu Kalibrasi', 'Rak B1 - Lab Fisika'],
    ];
    $stmtAlat = $pdo->prepare("INSERT INTO alat (kode_alat, nama_alat, kategori_id, stok_total, stok_tersedia, kondisi, lokasi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($alat as $a) {
        $stmtAlat->execute($a);
    }

    // Seed peminjam
    $peminjam = [
        ['20240101', 'Aulia Putri Rahmadani', 'XII IPA 1', '0812-3456-7890'],
        ['20240102', 'Dimas Pratama Putra', 'XI IPA 2', '0813-9876-5432'],
        ['20240103', 'Siti Nurhaliza', 'XII TKJ 1', '0856-1122-3344'],
        ['19880512', 'Dra. Ratna Dewi', 'Guru Kimia', '0811-2233-4455'],
        ['20240105', 'Rizky Maulana', 'X IPA 3', '0878-5566-7788'],
    ];
    $stmtPem = $pdo->prepare("INSERT INTO peminjam (nis_nip, nama, kelas_jabatan, no_hp) VALUES (?, ?, ?, ?)");
    foreach ($peminjam as $p) {
        $stmtPem->execute($p);
    }

    // Seed peminjaman
    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-2 days'));
    $nextWeek = date('Y-m-d', strtotime('+5 days'));
    $lastWeek = date('Y-m-d', strtotime('-7 days'));
    $fiveDaysAgo = date('Y-m-d', strtotime('-5 days'));

    $peminjaman = [
        ['PJM-2026-001', 1, 1, 2, $yesterday, $nextWeek, null, 'Dipinjam', 'Praktikum pengamatan sel tumbuhan'],
        ['PJM-2026-002', 2, 2, 1, $yesterday, $nextWeek, null, 'Dipinjam', 'Penimbangan sampel larutan'],
        ['PJM-2026-003', 3, 4, 2, $today, $nextWeek, null, 'Dipinjam', 'Uji rangkaian listrik dasar'],
        ['PJM-2026-004', 4, 3, 4, $lastWeek, $fiveDaysAgo, $fiveDaysAgo, 'Dikembalikan', 'Praktikum titrasi asam basa'],
        ['PJM-2026-005', 5, 5, 1, $yesterday, $nextWeek, null, 'Dipinjam', 'Pengukuran gelombang sinyal'],
        ['PJM-2026-006', 3, 7, 2, $today, $nextWeek, null, 'Dipinjam', 'Proyek sensor suhu ruang'],
    ];
    $stmtPin = $pdo->prepare("INSERT INTO peminjaman (kode_pinjam, peminjam_id, alat_id, jumlah, tanggal_pinjam, tanggal_kembali_rencana, tanggal_kembali_aktual, status, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($peminjaman as $pj) {
        $stmtPin->execute($pj);
    }
}
