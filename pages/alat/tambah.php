<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_alat'] ?? '');
    $nama = trim($_POST['nama_alat'] ?? '');
    $kategoriId = (int)($_POST['kategori_id'] ?? 0);
    $stok = max(0, (int)($_POST['stok_total'] ?? 0));
    $kondisi = trim($_POST['kondisi'] ?? 'Baik');
    $lokasi = trim($_POST['lokasi'] ?? 'Lab Utama');

    if ($kode === '' || $nama === '' || $kategoriId <= 0) {
        $error = 'Kode alat, nama alat, dan kategori wajib diisi.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO alat (kode_alat, nama_alat, kategori_id, stok_total, stok_tersedia, kondisi, lokasi) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$kode, $nama, $kategoriId, $stok, $stok, $kondisi, $lokasi]);
            set_flash('success', 'Alat baru berhasil ditambahkan.');
            header('Location: /alat');
            exit;
        } catch (PDOException $ex) {
            $error = 'Kode alat sudah terdaftar atau data tidak valid.';
        }
    }
}

render_header('Tambah Alat', 'alat', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Form Tambah Alat</h2>
        <a href="/alat" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-stack">
        <div class="form-row">
            <div class="form-group">
                <label>Kode Alat</label>
                <input type="text" name="kode_alat" placeholder="Contoh: ALT-009" value="<?= e($_POST['kode_alat'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= (int)$k['id'] ?>" <?= (int)($_POST['kategori_id'] ?? 0) === (int)$k['id'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" value="<?= e($_POST['nama_alat'] ?? '') ?>" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Stok Total</label>
                <input type="number" name="stok_total" min="0" value="<?= e($_POST['stok_total'] ?? '1') ?>" required>
            </div>
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi">
                    <option value="Baik">Baik</option>
                    <option value="Perlu Kalibrasi">Perlu Kalibrasi</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Lokasi Penyimpanan</label>
            <input type="text" name="lokasi" value="<?= e($_POST['lokasi'] ?? 'Lab Utama') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Alat</button>
    </form>
</div>

<?php render_footer(); ?>
