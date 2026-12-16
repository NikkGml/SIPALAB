<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$query = "SELECT p.*, pem.nama AS nama_peminjam
          FROM peminjaman p
          INNER JOIN peminjam pem ON pem.id = p.peminjam_id
          WHERE p.status IN ('dipinjam', 'terlambat')
          ORDER BY p.id DESC";
$result = $conn->query($query);

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Pengembalian Alat</h2>
    </div>

    <?php while ($row = $result->fetch_assoc()): ?>
        <?php
            $detailQuery = $conn->prepare('SELECT dp.*, a.nama_alat FROM detail_peminjaman dp INNER JOIN alat a ON a.id = dp.alat_id WHERE dp.peminjaman_id = ?');
            $detailQuery->bind_param('i', $row['id']);
            $detailQuery->execute();
            $detailResult = $detailQuery->get_result();
        ?>
        <div class="panel">
            <h3><?php echo e($row['nama_peminjam']); ?></h3>
            <p><strong>Tanggal Pinjam:</strong> <?php echo e($row['tanggal_pinjam']); ?> | <strong>Jatuh Tempo:</strong> <?php echo e($row['tanggal_kembali_rencana']); ?></p>
            <p><strong>Status:</strong> <?php echo e($row['status']); ?></p>

            <form method="POST" action="/pages/pengembalian/proses.php">
                <input type="hidden" name="peminjaman_id" value="<?php echo e($row['id']); ?>">
                <div class="form-group">
                    <label>Tanggal Kembali Aktual</label>
                    <input type="date" name="tanggal_kembali_aktual" required>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Alat</th>
                            <th>Jumlah</th>
                            <th>Kondisi Saat Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($detail = $detailResult->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo e($detail['nama_alat']); ?></td>
                                <td><?php echo e($detail['jumlah']); ?></td>
                                <td>
                                    <select name="kondisi[<?php echo e($detail['alat_id']); ?>]">
                                        <option value="baik">baik</option>
                                        <option value="rusak ringan">rusak ringan</option>
                                        <option value="rusak berat">rusak berat</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <button type="submit" class="btn btn-primary">Proses Pengembalian</button>
            </form>
        </div>
        <?php $detailQuery->close(); ?>
    <?php endwhile; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
