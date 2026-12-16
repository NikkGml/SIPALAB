<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/layout.php';

$user = require_login();
$pdo = get_db();

$totalAlat = (int)$pdo->query("SELECT COALESCE(SUM(stok_total), 0) FROM alat")->fetchColumn();
$alatTersedia = (int)$pdo->query("SELECT COALESCE(SUM(stok_tersedia), 0) FROM alat")->fetchColumn();
$totalKategori = (int)$pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalPeminjam = (int)$pdo->query("SELECT COUNT(*) FROM peminjam")->fetchColumn();
$pinjamAktif = (int)$pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'")->fetchColumn();

$recentLoans = $pdo->query("
    SELECT pj.*, pm.nama AS nama_peminjam, pm.kelas_jabatan, a.nama_alat
    FROM peminjaman pj
    JOIN peminjam pm ON pm.id = pj.peminjam_id
    JOIN alat a ON a.id = pj.alat_id
    ORDER BY pj.id DESC
    LIMIT 6
")->fetchAll();

$kategoriStats = $pdo->query("
    SELECT k.nama_kategori, COALESCE(SUM(a.stok_total), 0) AS total_unit
    FROM kategori k
    LEFT JOIN alat a ON a.kategori_id = k.id
    GROUP BY k.id, k.nama_kategori
    ORDER BY total_unit DESC
")->fetchAll();

$maxUnit = max(1, ...array_map(fn($r) => (int)$r['total_unit'], $kategoriStats ?: [['total_unit' => 1]]));

render_header('Dashboard', 'dashboard', $user);
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Unit Alat</div>
        <div class="stat-value"><?= $totalAlat ?></div>
        <div class="stat-sub"><?= $alatTersedia ?> unit siap dipinjam</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kategori Alat</div>
        <div class="stat-value"><?= $totalKategori ?></div>
        <div class="stat-sub">Kelompok inventaris lab</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Data Peminjam</div>
        <div class="stat-value"><?= $totalPeminjam ?></div>
        <div class="stat-sub">Siswa &amp; guru terdaftar</div>
    </div>
    <div class="stat-card accent">
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-value"><?= $pinjamAktif ?></div>
        <div class="stat-sub">Transaksi aktif</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h2>Peminjaman Terbaru</h2>
            <a href="/peminjaman/tambah" class="btn btn-primary btn-sm">+ Pinjam Alat</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$recentLoans): ?>
                    <tr><td colspan="4" class="empty">Belum ada transaksi peminjaman.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentLoans as $row): ?>
                        <tr>
                            <td><a href="/peminjaman/detail?id=<?= (int)$row['id'] ?>"><strong><?= e($row['kode_pinjam']) ?></strong></a></td>
                            <td>
                                <div><?= e($row['nama_peminjam']) ?></div>
                                <small class="muted"><?= e($row['kelas_jabatan']) ?></small>
                            </td>
                            <td><?= e($row['nama_alat']) ?> (<?= (int)$row['jumlah'] ?>)</td>
                            <td>
                                <span class="badge <?= $row['status'] === 'Dipinjam' ? 'badge-warning' : 'badge-success' ?>">
                                    <?= e($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Distribusi Unit per Kategori</h2>
            <a href="/alat" class="btn btn-outline btn-sm">Lihat Alat</a>
        </div>
        <div class="chart-bars">
            <?php foreach ($kategoriStats as $stat): ?>
                <?php $pct = round(((int)$stat['total_unit'] / $maxUnit) * 100); ?>
                <div class="bar-row">
                    <div class="bar-meta">
                        <span><?= e($stat['nama_kategori']) ?></span>
                        <strong><?= (int)$stat['total_unit'] ?> unit</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: <?= $pct ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php render_footer(); ?>
