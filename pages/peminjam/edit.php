<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM peminjam WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    set_flash('danger', 'Data peminjam tidak ditemukan.');
    header('Location: /peminjam');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis_nip'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelas = trim($_POST['kelas_jabatan'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '-');

    if ($nis === '' || $nama === '' || $kelas === '') {
        $error = 'NIS/NIP, nama, dan kelas/jabatan wajib diisi.';
    } else {
        try {
            $upd = $pdo->prepare("UPDATE peminjam SET nis_nip=?, nama=?, kelas_jabatan=?, no_hp=? WHERE id=?");
            $upd->execute([$nis, $nama, $kelas, $hp, $id]);
            set_flash('success', 'Data peminjam berhasil diperbarui.');
            header('Location: /peminjam');
            exit;
        } catch (PDOException $ex) {
            $error = 'NIS/NIP sudah digunakan oleh peminjam lain.';
        }
    }
}

render_header('Edit Peminjam', 'peminjam', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Edit Peminjam</h2>
        <a href="/peminjam" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST" class="form-stack">
        <div class="form-row">
            <div class="form-group">
                <label>NIS / NIP</label>
                <input type="text" name="nis_nip" value="<?= e($row['nis_nip']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kelas / Jabatan</label>
                <input type="text" name="kelas_jabatan" value="<?= e($row['kelas_jabatan']) ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="<?= e($row['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" value="<?= e($row['no_hp']) ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

<?php render_footer(); ?>
