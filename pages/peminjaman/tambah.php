<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();

$peminjamList = $pdo->query("SELECT * FROM peminjam ORDER BY nama")->fetchAll();
$alatList = $pdo->query("SELECT * FROM alat WHERE stok_tersedia > 0 ORDER BY nama_alat")->fetchAll();

render_header('Buat Peminjaman Baru', 'peminjaman', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Form Peminjaman Alat</h2>
        <a href="/peminjaman" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <form method="POST" action="/peminjaman/proses" class="form-stack">
        <div class="form-row">
            <div class="form-group">
                <label>Peminjam</label>
                <select name="peminjam_id" required>
                    <option value="">-- Pilih Peminjam --</option>
                    <?php foreach ($peminjamList as $pm): ?>
                        <option value="<?= (int)$pm['id'] ?>"><?= e($pm['nama']) ?> (<?= e($pm['kelas_jabatan']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Alat Laboratorium</label>
                <select name="alat_id" required>
                    <option value="">-- Pilih Alat --</option>
                    <?php foreach ($alatList as $a): ?>
                        <option value="<?= (int)$a['id'] ?>"><?= e($a['nama_alat']) ?> (Tersedia: <?= (int)$a['stok_tersedia'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Jumlah Unit</label>
                <input type="number" name="jumlah" min="1" value="1" required>
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Rencana Kembali</label>
                <input type="date" name="tanggal_kembali_rencana" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Catatan / Keperluan</label>
            <textarea name="catatan" rows="3" placeholder="Contoh: Praktikum Fisika Kelas XI"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Proses Peminjaman</button>
    </form>
</div>

<?php render_footer(); ?>
