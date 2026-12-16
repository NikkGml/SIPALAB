<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$peminjamQuery = $conn->query('SELECT * FROM peminjam ORDER BY nama ASC');
$alatQuery = $conn->query('SELECT * FROM alat WHERE jumlah_stok > 0 ORDER BY nama_alat ASC');

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Tambah Peminjaman</h2>
    </div>

    <form method="POST" action="/pages/peminjaman/proses.php" class="form-box">
        <div class="form-grid">
            <div class="form-group">
                <label>Peminjam</label>
                <select name="peminjam_id" required>
                    <option value="">-- Pilih Peminjam --</option>
                    <?php while ($p = $peminjamQuery->fetch_assoc()): ?>
                        <option value="<?php echo e($p['id']); ?>"><?php echo e($p['nama']); ?> (<?php echo e($p['nis_nip']); ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kembali Rencana</label>
                <input type="date" name="tanggal_kembali_rencana" required>
            </div>
        </div>

        <h3>Daftar Alat</h3>
        <div id="alat-wrapper">
            <div class="row-item">
                <select name="alat_id[]" required>
                    <option value="">-- Pilih Alat --</option>
                    <?php while ($alat = $alatQuery->fetch_assoc()): ?>
                        <option value="<?php echo e($alat['id']); ?>"><?php echo e($alat['nama_alat']); ?> (stok: <?php echo e($alat['jumlah_stok']); ?>)</option>
                    <?php endwhile; ?>
                </select>
                <input type="number" name="jumlah[]" min="1" value="1" required>
            </div>
        </div>
        <button type="button" id="add-row" class="btn btn-secondary">Tambah Alat</button>
        <div class="form-action">
            <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
            <a class="btn btn-secondary" href="/pages/peminjaman/index.php">Kembali</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
