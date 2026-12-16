<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';
require_once dirname(__DIR__, 2) . '/config/layout.php';

$user = require_login();
$pdo = get_db();
$rows = $pdo->query("SELECT * FROM peminjam ORDER BY id DESC")->fetchAll();

render_header('Data Peminjam', 'peminjam', $user);
?>

<div class="card">
    <div class="card-header">
        <input type="search" class="search-input" data-table="peminjamTable" placeholder="Cari NIS/NIP, nama, atau kelas...">
        <a href="/peminjam/tambah" class="btn btn-primary">+ Tambah Peminjam</a>
    </div>
    <div class="table-wrap">
        <table id="peminjamTable">
            <thead>
                <tr>
                    <th>NIS / NIP</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas / Jabatan</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="5" class="empty">Belum ada data peminjam.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><code><?= e($row['nis_nip']) ?></code></td>
                        <td><strong><?= e($row['nama']) ?></strong></td>
                        <td><?= e($row['kelas_jabatan']) ?></td>
                        <td><?= e($row['no_hp']) ?></td>
                        <td class="actions">
                            <a href="/peminjam/edit?id=<?= (int)$row['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                            <a href="/peminjam/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus peminjam ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php render_footer(); ?>
