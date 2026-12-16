<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$result = $conn->query('SELECT * FROM kategori_alat ORDER BY id DESC');

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Data Kategori Alat</h2>
        <a class="btn btn-primary" href="/pages/kategori/tambah.php">Tambah Kategori</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['nama_kategori']); ?></td>
                    <td><?php echo e($row['deskripsi'] ?? '-'); ?></td>
                    <td>
                        <a class="btn btn-warning" href="/pages/kategori/edit.php?id=<?php echo e($row['id']); ?>">Edit</a>
                        <a class="btn btn-danger" href="/pages/kategori/hapus.php?id=<?php echo e($row['id']); ?>" data-confirm="Apakah Anda yakin ingin menghapus kategori ini?">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
