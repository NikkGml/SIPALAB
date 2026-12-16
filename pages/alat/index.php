<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$result = $conn->query('SELECT a.*, k.nama_kategori FROM alat a LEFT JOIN kategori_alat k ON k.id = a.kategori_id ORDER BY a.id DESC');

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Data Alat</h2>
        <a class="btn btn-primary" href="/pages/alat/tambah.php">Tambah Alat</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td>
                        <?php if (!empty($row['gambar_alat']) && file_exists(__DIR__ . '/../../' . $row['gambar_alat'])): ?>
                            <img src="/<?php echo e($row['gambar_alat']); ?>" alt="<?php echo e($row['nama_alat']); ?>" class="thumbnail">
                        <?php else: ?>
                            <span class="muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($row['kode_alat']); ?></td>
                    <td><?php echo e($row['nama_alat']); ?></td>
                    <td><?php echo e($row['nama_kategori'] ?? '-'); ?></td>
                    <td><?php echo e($row['kondisi']); ?></td>
                    <td><?php echo e($row['jumlah_stok']); ?></td>
                    <td>
                        <a class="btn btn-warning" href="/pages/alat/edit.php?id=<?php echo e($row['id']); ?>">Edit</a>
                        <a class="btn btn-danger" href="/pages/alat/hapus.php?id=<?php echo e($row['id']); ?>" data-confirm="Apakah Anda yakin ingin menghapus alat ini?">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
