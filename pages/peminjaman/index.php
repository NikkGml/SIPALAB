<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$query = "SELECT p.*, pem.nama AS nama_peminjam, u.nama_lengkap AS petugas
          FROM peminjaman p
          INNER JOIN peminjam pem ON pem.id = p.peminjam_id
          INNER JOIN users u ON u.id = p.user_id
          ORDER BY p.id DESC";
$result = $conn->query($query);

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Data Peminjaman</h2>
        <a class="btn btn-primary" href="/pages/peminjaman/tambah.php">Tambah Peminjaman</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Peminjam</th>
                <th>Petugas</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['nama_peminjam']); ?></td>
                    <td><?php echo e($row['petugas']); ?></td>
                    <td><?php echo e($row['tanggal_pinjam']); ?></td>
                    <td><?php echo e($row['tanggal_kembali_rencana']); ?></td>
                    <td><?php echo e($row['status']); ?></td>
                    <td>
                        <a class="btn btn-secondary" href="/pages/peminjaman/detail.php?id=<?php echo e($row['id']); ?>">Detail</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
