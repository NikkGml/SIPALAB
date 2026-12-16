<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$result = $conn->query('SELECT * FROM peminjam ORDER BY id DESC');

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Data Peminjam</h2>
        <a class="btn btn-primary" href="/pages/peminjam/tambah.php">Tambah Peminjam</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIS/NIP</th>
                <th>Nama</th>
                <th>Kelas/Jabatan</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['nis_nip']); ?></td>
                    <td><?php echo e($row['nama']); ?></td>
                    <td><?php echo e($row['kelas_jabatan']); ?></td>
                    <td><?php echo e($row['no_hp'] ?? '-'); ?></td>
                    <td>
                        <a class="btn btn-warning" href="/pages/peminjam/edit.php?id=<?php echo e($row['id']); ?>">Edit</a>
                        <a class="btn btn-danger" href="/pages/peminjam/hapus.php?id=<?php echo e($row['id']); ?>" data-confirm="Apakah Anda yakin ingin menghapus data peminjam ini?">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
