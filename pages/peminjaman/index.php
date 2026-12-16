<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();

$rows = $pdo->query("
    SELECT pj.*, pm.nama AS nama_peminjam, pm.kelas_jabatan, a.nama_alat, a.kode_alat
    FROM peminjaman pj
    JOIN peminjam pm ON pm.id = pj.peminjam_id
    JOIN alat a ON a.id = pj.alat_id
    ORDER BY pj.id DESC
")->fetchAll();

render_header('Data Peminjaman', 'peminjaman', $user);
?>

<div class="card">
    <div class="card-header">
        <input type="search" class="search-input" data-table="peminjamanTable" placeholder="Cari kode pinjam, nama peminjam, atau alat...">
        <a href="/peminjaman/tambah" class="btn btn-primary">+ Buat Peminjaman</a>
    </div>
    <div class="table-wrap">
        <table id="peminjamanTable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="8" class="empty">Belum ada transaksi peminjaman.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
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
                            <span class="badge <?= $row['status'] === 'Dipinjam' ? 'badge-warning' : 'badge-success' ?>">
                                <?= e($row['status']) ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="/peminjaman/detail?id=<?= (int)$row['id'] ?>" class="btn btn-outline btn-sm">Detail</a>
                            <?php if ($row['status'] === 'Dipinjam'): ?>
                                <a href="/pengembalian/proses?id=<?= (int)$row['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Tandai alat sudah dikembalikan?')">Kembalikan</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php render_footer(); ?>
