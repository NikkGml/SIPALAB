<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT p.*, pem.nama AS nama_peminjam, pem.nis_nip, u.nama_lengkap AS petugas FROM peminjaman p INNER JOIN peminjam pem ON pem.id = p.peminjam_id INNER JOIN users u ON u.id = p.user_id WHERE p.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$peminjaman = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$peminjaman) {
    setFlash('danger', 'Data peminjaman tidak ditemukan.');
    redirect('/pages/peminjaman/index.php');
}

$detailQuery = $conn->prepare('SELECT dp.*, a.nama_alat FROM detail_peminjaman dp INNER JOIN alat a ON a.id = dp.alat_id WHERE dp.peminjaman_id = ?');
$detailQuery->bind_param('i', $id);
$detailQuery->execute();
$detailResult = $detailQuery->get_result();

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Detail Peminjaman</h2>
    </div>

    <div class="detail-box">
        <p><strong>Peminjam:</strong> <?php echo e($peminjaman['nama_peminjam']); ?> (<?php echo e($peminjaman['nis_nip']); ?>)</p>
        <p><strong>Petugas:</strong> <?php echo e($peminjaman['petugas']); ?></p>
        <p><strong>Tanggal Pinjam:</strong> <?php echo e($peminjaman['tanggal_pinjam']); ?></p>
        <p><strong>Tanggal Kembali Rencana:</strong> <?php echo e($peminjaman['tanggal_kembali_rencana']); ?></p>
        <p><strong>Status:</strong> <?php echo e($peminjaman['status']); ?></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nama Alat</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($detail = $detailResult->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($detail['nama_alat']); ?></td>
                    <td><?php echo e($detail['jumlah']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div style="display: flex; gap: 10px; margin-top: 15px;">
        <a class="btn btn-secondary" href="/pages/peminjaman/index.php">Kembali</a>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
