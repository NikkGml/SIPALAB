<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    if ($nama === '') {
        $error = 'Nama kategori wajib diisi.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
        $stmt->execute([$nama, $deskripsi]);
        set_flash('success', 'Kategori berhasil ditambahkan.');
        header('Location: /kategori');
        exit;
    }
}

render_header('Tambah Kategori', 'kategori', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Tambah Kategori</h2>
        <a href="/kategori" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-stack">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= e($_POST['nama_kategori'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"><?= e($_POST['deskripsi'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
    </form>
</div>

<?php render_footer(); ?>
