<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT pj.*, pm.nis_nip, pm.nama AS nama_peminjam, pm.kelas_jabatan, pm.no_hp,
           a.kode_alat, a.nama_alat, a.lokasi
    FROM peminjaman pj
    JOIN peminjam pm ON pm.id = pj.peminjam_id
    JOIN alat a ON a.id = pj.alat_id
    WHERE pj.id = ?
");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    set_flash('danger', 'Transaksi peminjaman tidak ditemukan.');
    header('Location: /peminjaman');
    exit;
}

render_header('Detail Peminjaman', 'peminjaman', $user);
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Detail Transaksi <?= e($row['kode_pinjam']) ?></h2>
        <a href="/peminjaman" class="btn btn-outline btn-sm">Kembali</a>
    </div>
    <div class="detail-grid">
        <div><span class="muted">Kode Peminjaman</span><strong><?= e($row['kode_pinjam']) ?></strong></div>
        <div><span class="muted">Status</span>
            <span class="badge <?= $row['status'] === 'Dipinjam' ? 'badge-warning' : 'badge-success' ?>"><?= e($row['status']) ?></span>
        </div>
        <div><span class="muted">Nama Peminjam</span><strong><?= e($row['nama_peminjam']) ?> (<?= e($row['nis_nip']) ?>)</strong></div>
        <div><span class="muted">Kelas / Jabatan</span><strong><?= e($row['kelas_jabatan']) ?></strong></div>
        <div><span class="muted">Alat</span><strong><?= e($row['kode_alat']) ?> — <?= e($row['nama_alat']) ?></strong></div>
        <div><span class="muted">Jumlah</span><strong><?= (int)$row['jumlah'] ?> unit</strong></div>
        <div><span class="muted">Tanggal Pinjam</span><strong><?= e($row['tanggal_pinjam']) ?></strong></div>
        <div><span class="muted">Rencana Kembali</span><strong><?= e($row['tanggal_kembali_rencana']) ?></strong></div>
        <div><span class="muted">Tanggal Kembali Aktual</span><strong><?= e($row['tanggal_kembali_aktual'] ?: '-') ?></strong></div>
        <div><span class="muted">Catatan</span><strong><?= e($row['catatan'] ?: '-') ?></strong></div>
    </div>

    <?php if ($row['status'] === 'Dipinjam'): ?>
        <div style="margin-top:1.5rem;">
            <a href="/pengembalian/proses?id=<?= (int)$row['id'] ?>" class="btn btn-success" onclick="return confirm('Konfirmasi pengembalian alat ini?')">Proses Pengembalian Sekarang</a>
        </div>
    <?php endif; ?>
</div>

<?php render_footer(); ?>
