<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM kategori WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    set_flash('danger', 'Kategori tidak ditemukan.');
    header('Location: /kategori');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $upd = $pdo->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
        $upd->execute([$nama, $deskripsi, $id]);
        set_flash('success', 'Kategori berhasil diperbarui.');
        header('Location: /kategori');
        exit;
    }
}

render_header('Edit Kategori', 'kategori', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Edit Kategori</h2>
        <a href="/kategori" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-stack">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= e($row['nama_kategori']) ?>" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"><?= e($row['deskripsi']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

<?php render_footer(); ?>
