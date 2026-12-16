<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM kategori_alat WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$kategori = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$kategori) {
    setFlash('danger', 'Kategori tidak ditemukan.');
    redirect('/pages/kategori/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($namaKategori === '') {
        setFlash('danger', 'Nama kategori wajib diisi.');
        redirect('/pages/kategori/edit.php?id=' . $id);
    }

    $update = $conn->prepare('UPDATE kategori_alat SET nama_kategori = ?, deskripsi = ? WHERE id = ?');
    $update->bind_param('ssi', $namaKategori, $deskripsi, $id);

    if ($update->execute()) {
        setFlash('success', 'Data berhasil diperbarui');
    } else {
        setFlash('danger', 'Terjadi kesalahan saat memperbarui data');
    }

    $update->close();
    redirect('/pages/kategori/index.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Edit Kategori</h2>
    </div>

    <form method="POST" action="/pages/kategori/edit.php?id=<?php echo e($id); ?>" class="form-box">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?php echo e($kategori['nama_kategori']); ?>" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"><?php echo e($kategori['deskripsi'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/pages/kategori/index.php">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
