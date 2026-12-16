<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();

$rows = $pdo->query("
    SELECT k.*, COUNT(a.id) AS jumlah_alat
    FROM kategori k
    LEFT JOIN alat a ON a.kategori_id = k.id
    GROUP BY k.id
    ORDER BY k.id DESC
")->fetchAll();

render_header('Kategori Alat', 'kategori', $user);
?>

<div class="card">
    <div class="card-header">
        <input type="search" class="search-input" data-table="kategoriTable" placeholder="Cari kategori...">
        <a href="/kategori/tambah" class="btn btn-primary">+ Tambah Kategori</a>
    </div>
    <div class="table-wrap">
        <table id="kategoriTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Jenis Alat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="empty">Belum ada kategori.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= e($row['nama_kategori']) ?></strong></td>
                        <td><?= e($row['deskripsi']) ?></td>
                        <td><span class="badge badge-info"><?= (int)$row['jumlah_alat'] ?> jenis</span></td>
                        <td class="actions">
                            <a href="/kategori/edit?id=<?= (int)$row['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                            <a href="/kategori/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php render_footer(); ?>
