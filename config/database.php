<?php
/**
 * Konfigurasi Database SIPALAB (SQLite Drop-in Compatible dengan MySQLi)
 * Database SQLite ikut di dalam repository sehingga langsung berjalan di Vercel maupun localhost.
 */

if (!defined('MYSQLI_ASSOC')) {
    define('MYSQLI_ASSOC', 1);
}

if (!class_exists('mysqli_sql_exception')) {
    class mysqli_sql_exception extends Exception {}
}

class SQLiteResultCompat
{
    private array $rows;
    private int $index = 0;
    public int $num_rows;

    public function __construct(array $rows)
    {
        $this->rows = array_values($rows);
        $this->num_rows = count($this->rows);
    }

    public function fetch_assoc(): ?array
    {
        if ($this->index >= $this->num_rows) {
            return null;
        }
        return $this->rows[$this->index++];
    }

    public function fetch_all(int $mode = MYSQLI_ASSOC): array
    {
        return $this->rows;
    }
}

class SQLiteStmtCompat
{
    private PDO $pdo;
    private SQLiteMysqliCompat $conn;
    private string $sql;
    private array $boundVars = [];
    private ?PDOStatement $stmt = null;
    public int $affected_rows = 0;
    public int $insert_id = 0;

    public function __construct(PDO $pdo, SQLiteMysqliCompat $conn, string $sql)
    {
        $this->pdo = $pdo;
        $this->conn = $conn;
        $this->sql = $sql;
    }

    public function bind_param(string $types, &...$vars): bool
    {
        $this->boundVars = [];
        foreach ($vars as $i => &$v) {
            $this->boundVars[$i] = &$v;
        }
        return true;
    }

    public function execute(): bool
    {
        try {
            $this->stmt = $this->pdo->prepare($this->sql);
            $params = [];
            foreach ($this->boundVars as $v) {
                $params[] = $v;
            }
            $ok = $this->stmt->execute($params);
            $this->affected_rows = $this->stmt->rowCount();
            if (stripos(ltrim($this->sql), 'INSERT') === 0) {
                $this->insert_id = (int)$this->pdo->lastInsertId();
                $this->conn->insert_id = $this->insert_id;
            }
            return $ok;
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            $code = (str_contains($msg, 'FOREIGN KEY constraint failed')) ? 1451 : (int)$e->getCode();
            throw new mysqli_sql_exception($msg, $code, $e);
        }
    }

    public function get_result(): SQLiteResultCompat
    {
        if (!$this->stmt) {
            return new SQLiteResultCompat([]);
        }
        return new SQLiteResultCompat($this->stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function close(): bool
    {
        $this->stmt = null;
        return true;
    }
}

class SQLiteMysqliCompat
{
    public PDO $pdo;
    public ?string $connect_error = null;
    public int $insert_id = 0;
    public int $affected_rows = 0;

    public function __construct(string $dbPath)
    {
        try {
            $dir = dirname($dbPath);
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            $this->pdo = new PDO('sqlite:' . $dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->exec('PRAGMA foreign_keys = ON;');
        } catch (PDOException $e) {
            $this->connect_error = $e->getMessage();
        }
    }

    public function query(string $sql): SQLiteResultCompat|bool
    {
        try {
            $trimmed = ltrim($sql);
            if (preg_match('/^(SELECT|PRAGMA|WITH)\b/i', $trimmed)) {
                $stmt = $this->pdo->query($sql);
                return new SQLiteResultCompat($stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : []);
            }
            $affected = $this->pdo->exec($sql);
            $this->affected_rows = $affected === false ? 0 : (int)$affected;
            if (preg_match('/^INSERT\b/i', $trimmed)) {
                $this->insert_id = (int)$this->pdo->lastInsertId();
            }
            return true;
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            $code = (str_contains($msg, 'FOREIGN KEY constraint failed')) ? 1451 : (int)$e->getCode();
            throw new mysqli_sql_exception($msg, $code, $e);
        }
    }

    public function prepare(string $sql): SQLiteStmtCompat|false
    {
        return new SQLiteStmtCompat($this->pdo, $this, $sql);
    }

    public function begin_transaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    public function rollback(): bool
    {
        if ($this->pdo->inTransaction()) {
            return $this->pdo->rollBack();
        }
        return true;
    }
}

$baseDir = dirname(__DIR__);
$seedDbPath = $baseDir . '/database/sipalab.sqlite';
$isVercel = getenv('VERCEL') || getenv('VERCEL_ENV') || is_dir('/var/task');
$activeDbPath = $isVercel ? '/tmp/sipalab.sqlite' : $seedDbPath;

if ($isVercel && (!file_exists($activeDbPath) || filesize($activeDbPath) === 0)) {
    if (file_exists($seedDbPath) && filesize($seedDbPath) > 0) {
        @copy($seedDbPath, $activeDbPath);
    }
}

$conn = new SQLiteMysqliCompat($activeDbPath);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

function initSipalabSqliteSchema(SQLiteMysqliCompat $conn): void
{
    $conn->query("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        nama_lengkap VARCHAR(100) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'petugas',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS kategori_alat (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama_kategori VARCHAR(50) UNIQUE NOT NULL,
        deskripsi VARCHAR(255) NULL
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS alat (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        kode_alat VARCHAR(20) UNIQUE NOT NULL,
        nama_alat VARCHAR(100) NOT NULL,
        kategori_id INTEGER NOT NULL,
        kondisi VARCHAR(30) NOT NULL DEFAULT 'baik',
        jumlah_stok INTEGER NOT NULL DEFAULT 1,
        gambar_alat VARCHAR(255) NULL,
        deskripsi TEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (kategori_id) REFERENCES kategori_alat(id)
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS peminjam (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nis_nip VARCHAR(20) UNIQUE NOT NULL,
        nama VARCHAR(100) NOT NULL,
        kelas_jabatan VARCHAR(50) NOT NULL,
        no_hp VARCHAR(15) NULL
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS peminjaman (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        peminjam_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        tanggal_pinjam DATE NOT NULL,
        tanggal_kembali_rencana DATE NOT NULL,
        tanggal_kembali_aktual DATE NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'dipinjam',
        FOREIGN KEY (peminjam_id) REFERENCES peminjam(id),
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS detail_peminjaman (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        peminjaman_id INTEGER NOT NULL,
        alat_id INTEGER NOT NULL,
        jumlah INTEGER NOT NULL,
        kondisi_saat_kembali VARCHAR(30) NULL,
        FOREIGN KEY (peminjaman_id) REFERENCES peminjaman(id),
        FOREIGN KEY (alat_id) REFERENCES alat(id)
    )");
}

function ensureDefaultUsers(SQLiteMysqliCompat $conn): void
{
    $countUsers = (int)$conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
    if ($countUsers > 0) {
        return;
    }

    $defaultUsers = [
        ['admin', 'admin123', 'Administrator', 'admin'],
        ['petugas', 'petugas123', 'Petugas Lab', 'petugas'],
    ];
    foreach ($defaultUsers as $u) {
        $hash = password_hash($u[1], PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $u[0], $hash, $u[2], $u[3]);
        $stmt->execute();
        $stmt->close();
    }

    // Seed kategori_alat (dari database/sipalab.sql)
    $kategori = [
        [1, 'Multimedia', 'Peralatan presentasi dan multimedia'],
        [2, 'Perangkat Input', 'Keyboard, mouse, drawing pad, dan perangkat masukan'],
        [3, 'Jaringan', 'Router, switch, access point, dan perangkat LAN'],
        [4, 'Kabel', 'Kabel data, HDMI, LAN, dan konektor pendukung'],
        [5, 'Perangkat Audio', 'Headset, mikrofon, dan speaker laboratorium'],
    ];
    foreach ($kategori as $k) {
        $s = $conn->prepare('INSERT OR IGNORE INTO kategori_alat (id, nama_kategori, deskripsi) VALUES (?, ?, ?)');
        $s->bind_param('iss', $k[0], $k[1], $k[2]);
        $s->execute();
        $s->close();
    }

    // Seed alat (dari database/sipalab.sql)
    $alat = [
        [1, 'ALT001', 'Proyektor Epson', 1, 'baik', 2, 'assets/images/alat/proyektor_epson.jpg', 'Proyektor ruang lab komputer'],
        [2, 'ALT002', 'Keyboard Logitech', 2, 'baik', 10, 'assets/images/alat/keyboard_logitech.jpg', 'Keyboard kabel USB standar lab'],
        [3, 'ALT003', 'Mouse Logitech', 2, 'baik', 10, 'assets/images/alat/mouse_logitech.jpg', 'Mouse optik USB lab'],
        [4, 'ALT004', 'Router TP-Link ROG', 3, 'baik', 3, 'assets/images/alat/router_rog.jpg', 'Router wireless untuk praktikum jaringan'],
        [5, 'ALT005', 'Kabel HDMI', 4, 'baik', 5, 'assets/images/alat/kabel_hdmi.jpg', 'Kabel HDMI 1.5 meter'],
        [6, 'ALT006', 'Headset', 5, 'baik', 8, 'assets/images/alat/headset.jpg', 'Headset audio untuk lab multimedia'],
        [7, 'ALT007', 'Webcam Logitech HD', 1, 'baik', 6, 'assets/images/alat/webcam.jpg', 'Webcam Full HD 1080p dengan mikrofon internal'],
        [8, 'ALT008', 'Switch Hub 8-Port TP-Link', 3, 'baik', 4, 'assets/images/alat/switch_hub.jpg', 'Switch unmanaged 8 port Gigabit Ethernet'],
    ];
    foreach ($alat as $a) {
        $s = $conn->prepare('INSERT OR IGNORE INTO alat (id, kode_alat, nama_alat, kategori_id, kondisi, jumlah_stok, gambar_alat, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $s->bind_param('issisiss', $a[0], $a[1], $a[2], $a[3], $a[4], $a[5], $a[6], $a[7]);
        $s->execute();
        $s->close();
    }

    // Seed peminjam (dari database/sipalab.sql)
    $peminjam = [
        [1, '12001', 'Afa El Yuma Pratama', 'XI RPL 2', '081234567801'],
        [2, '12002', 'Ahmad Subhan Zaki', 'XI RPL 2', '081234567802'],
        [3, '12004', 'Amelia Putri Roshida', 'XI RPL 2', '085712345604'],
        [4, '12007', 'Arkana Esa Dewa', 'XI RPL 2', '085812345607'],
        [5, '12009', 'Aura Bunga Savania', 'XI RPL 2', '087812345609'],
        [6, '12013', 'Fadhil Akbar Hermansyah', 'XI RPL 2', '082112345613'],
        [7, '12019', 'Indi Agri Faresa', 'XI RPL 2', '089612345619'],
        [8, '12022', 'Kesya Dwi Oktaviola', 'XI RPL 2', '085212345622'],
        [9, '12026', 'Muhammad Mubarok', 'XI RPL 2', '081312345626'],
        [10, '12031', 'Raihan Adian Tamaami', 'XI RPL 2', '087712345631'],
    ];
    foreach ($peminjam as $pm) {
        $s = $conn->prepare('INSERT OR IGNORE INTO peminjam (id, nis_nip, nama, kelas_jabatan, no_hp) VALUES (?, ?, ?, ?, ?)');
        $s->bind_param('issss', $pm[0], $pm[1], $pm[2], $pm[3], $pm[4]);
        $s->execute();
        $s->close();
    }

    // Seed contoh transaksi peminjaman
    $today = date('Y-m-d');
    $nextWeek = date('Y-m-d', strtotime('+7 days'));
    $yesterday = date('Y-m-d', strtotime('-2 days'));

    $conn->query("INSERT OR IGNORE INTO peminjaman (id, peminjam_id, user_id, tanggal_pinjam, tanggal_kembali_rencana, tanggal_kembali_aktual, status) VALUES
        (1, 7, 2, '$yesterday', '$nextWeek', NULL, 'dipinjam'),
        (2, 1, 2, '$yesterday', '$today', '$today', 'dikembalikan'),
        (3, 6, 1, '$today', '$nextWeek', NULL, 'dipinjam')");

    $conn->query("INSERT OR IGNORE INTO detail_peminjaman (id, peminjaman_id, alat_id, jumlah, kondisi_saat_kembali) VALUES
        (1, 1, 4, 1, NULL),
        (2, 2, 6, 2, 'baik'),
        (3, 3, 1, 1, NULL)");
}

initSipalabSqliteSchema($conn);
ensureDefaultUsers($conn);
