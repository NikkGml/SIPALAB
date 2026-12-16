<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();

$alat = $pdo->query("
    SELECT a.*, k.nama_kategori
    FROM alat a
    JOIN kategori k ON k.id = a.kategori_id
    ORDER BY a.id DESC
")->fetchAll();

render_header('Data Alat Laboratorium', 'alat', $user);
?>

<div class="card">
    <div class="card-header">
        <input type="search" class="search-input" data-table="alatTable" placeholder="Cari kode, nama alat, atau lokasi...">
        <a href="/alat/tambah" class="btn btn-primary">+ Tambah Alat</a>
    </div>
    <div class="table-wrap">
        <table id="alatTable">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Stok (Tersedia/Total)</th>
                    <th>Kondisi</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$alat): ?>
                <tr><td colspan="7" class="empty">Belum ada data alat.</td></tr>
            <?php else: ?>
                <?php foreach ($alat as $row): ?>
                    <tr>
                        <td><code><?= e($row['kode_alat']) ?></code></td>
                        <td><strong><?= e($row['nama_alat']) ?></strong></td>
                        <td><?= e($row['nama_kategori']) ?></td>
                        <td><?= (int)$row['stok_tersedia'] ?> / <?= (int)$row['stok_total'] ?></td>
                        <td>
                            <span class="badge <?= $row['kondisi'] === 'Baik' ? 'badge-success' : 'badge-warning' ?>">
                                <?= e($row['kondisi']) ?>
                            </span>
                        </td>
                        <td><?= e($row['lokasi']) ?></td>
                        <td class="actions">
                            <a href="/alat/edit?id=<?= (int)$row['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                            <a href="/alat/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus alat ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php render_footer(); ?>
