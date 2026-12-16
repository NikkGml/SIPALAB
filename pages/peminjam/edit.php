<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM peminjam WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$peminjam = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$peminjam) {
    setFlash('danger', 'Data peminjam tidak ditemukan.');
    redirect('/pages/peminjam/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisNip = trim($_POST['nis_nip'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelasJabatan = trim($_POST['kelas_jabatan'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');

    if ($nisNip === '' || $nama === '' || $kelasJabatan === '') {
        setFlash('danger', 'NIS/NIP, nama, dan kelas/jabatan wajib diisi.');
        redirect('/pages/peminjam/edit.php?id=' . $id);
    }

    $update = $conn->prepare('UPDATE peminjam SET nis_nip = ?, nama = ?, kelas_jabatan = ?, no_hp = ? WHERE id = ?');
    $update->bind_param('ssssi', $nisNip, $nama, $kelasJabatan, $noHp, $id);

    if ($update->execute()) {
        setFlash('success', 'Data berhasil diperbarui');
    } else {
        setFlash('danger', 'Terjadi kesalahan saat memperbarui data');
    }

    $update->close();
    redirect('/pages/peminjam/index.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Edit Peminjam</h2>
    </div>

    <form method="POST" action="/pages/peminjam/edit.php?id=<?php echo e($id); ?>" class="form-box">
        <div class="form-grid">
            <div class="form-group">
                <label>NIS/NIP</label>
                <input type="text" name="nis_nip" value="<?php echo e($peminjam['nis_nip']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="<?php echo e($peminjam['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kelas / Jabatan</label>
                <input type="text" name="kelas_jabatan" value="<?php echo e($peminjam['kelas_jabatan']); ?>" required>
            </div>
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?php echo e($peminjam['no_hp'] ?? ''); ?>" maxlength="15">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/pages/peminjam/index.php">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
