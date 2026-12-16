<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM alat WHERE id = ?");
$stmt->execute([$id]);
$alat = $stmt->fetch();

if (!$alat) {
    set_flash('danger', 'Data alat tidak ditemukan.');
    header('Location: /alat');
    exit;
}

$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_alat'] ?? '');
    $nama = trim($_POST['nama_alat'] ?? '');
    $kategoriId = (int)($_POST['kategori_id'] ?? 0);
    $stokTotal = max(0, (int)($_POST['stok_total'] ?? 0));
    $stokTersedia = max(0, min($stokTotal, (int)($_POST['stok_tersedia'] ?? 0)));
    $kondisi = trim($_POST['kondisi'] ?? 'Baik');
    $lokasi = trim($_POST['lokasi'] ?? '');

    if ($kode === '' || $nama === '' || $kategoriId <= 0) {
        $error = 'Kode alat, nama alat, dan kategori wajib diisi.';
    } else {
        try {
            $upd = $pdo->prepare("UPDATE alat SET kode_alat=?, nama_alat=?, kategori_id=?, stok_total=?, stok_tersedia=?, kondisi=?, lokasi=? WHERE id=?");
            $upd->execute([$kode, $nama, $kategoriId, $stokTotal, $stokTersedia, $kondisi, $lokasi, $id]);
            set_flash('success', 'Data alat berhasil diperbarui.');
            header('Location: /alat');
            exit;
        } catch (PDOException $ex) {
            $error = 'Gagal memperbarui data alat (kode mungkin duplikat).';
        }
    }
}

render_header('Edit Alat', 'alat', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Edit Alat</h2>
        <a href="/alat" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-stack">
        <div class="form-row">
            <div class="form-group">
                <label>Kode Alat</label>
                <input type="text" name="kode_alat" value="<?= e($alat['kode_alat']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" required>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= (int)$k['id'] ?>" <?= (int)$alat['kategori_id'] === (int)$k['id'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" value="<?= e($alat['nama_alat']) ?>" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Stok Total</label>
                <input type="number" name="stok_total" min="0" value="<?= (int)$alat['stok_total'] ?>" required>
            </div>
            <div class="form-group">
                <label>Stok Tersedia</label>
                <input type="number" name="stok_tersedia" min="0" value="<?= (int)$alat['stok_tersedia'] ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi">
                    <?php foreach (['Baik', 'Perlu Kalibrasi', 'Rusak Ringan'] as $opt): ?>
                        <option value="<?= e($opt) ?>" <?= $alat['kondisi'] === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" value="<?= e($alat['lokasi']) ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

<?php render_footer(); ?>
