<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();

$aktif = $pdo->query("
    SELECT pj.*, pm.nama AS nama_peminjam, pm.kelas_jabatan, a.nama_alat, a.kode_alat
    FROM peminjaman pj
    JOIN peminjam pm ON pm.id = pj.peminjam_id
    JOIN alat a ON a.id = pj.alat_id
    WHERE pj.status = 'Dipinjam'
    ORDER BY pj.tanggal_kembali_rencana ASC
")->fetchAll();

render_header('Pengembalian Alat', 'pengembalian', $user);
?>

<div class="card">
    <div class="card-header">
        <h2>Daftar Alat Sedang Dipinjam</h2>
        <input type="search" class="search-input" data-table="pengembalianTable" placeholder="Cari peminjam atau alat...">
    </div>
    <div class="table-wrap">
        <table id="pengembalianTable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$aktif): ?>
                <tr><td colspan="7" class="empty">Semua alat sudah dikembalikan.</td></tr>
            <?php else: ?>
                <?php foreach ($aktif as $row): ?>
                    <tr>
                        <td><code><?= e($row['kode_pinjam']) ?></code></td>
                        <td>
                            <strong><?= e($row['nama_peminjam']) ?></strong><br>
                            <small class="muted"><?= e($row['kelas_jabatan']) ?></small>
                        </td>
                        <td><?= e($row['nama_alat']) ?></td>
                        <td><?= (int)$row['jumlah'] ?> unit</td>
                        <td><?= e($row['tanggal_pinjam']) ?></td>
                        <td><?= e($row['tanggal_kembali_rencana']) ?></td>
                        <td>
                            <a href="/pengembalian/proses?id=<?= (int)$row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pengembalian alat ini?')">Kembalikan</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php render_footer(); ?>
