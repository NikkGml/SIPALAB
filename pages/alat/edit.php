<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$kategoriResult = $conn->query('SELECT * FROM kategori_alat ORDER BY nama_kategori ASC');
$stmt = $conn->prepare('SELECT * FROM alat WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$alat = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$alat) {
    setFlash('danger', 'Alat tidak ditemukan.');
    redirect('/pages/alat/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeAlat = trim($_POST['kode_alat'] ?? '');
    $namaAlat = trim($_POST['nama_alat'] ?? '');
    $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
    $kondisi = $_POST['kondisi'] ?? 'baik';
    $jumlahStok = (int) ($_POST['jumlah_stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($kodeAlat === '' || $namaAlat === '' || $kategoriId <= 0) {
        setFlash('danger', 'Kode alat, nama alat, dan kategori wajib diisi.');
        redirect('/pages/alat/edit.php?id=' . $id);
    }

    if ($jumlahStok < 0) {
        setFlash('danger', 'Stok tidak boleh kurang dari 0.');
        redirect('/pages/alat/edit.php?id=' . $id);
    }

    $gambarNama = $alat['gambar_alat'];
    if (!empty($_FILES['gambar_alat']['name'])) {
        $file = $_FILES['gambar_alat'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            setFlash('danger', 'Gambar hanya diperbolehkan format jpg, jpeg, atau png.');
            redirect('/pages/alat/edit.php?id=' . $id);
        }

        $folder = __DIR__ . '/../../assets/images/alat';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $gambarNama = 'assets/images/alat/' . time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $file['name']);
        $target = __DIR__ . '/../../' . $gambarNama;
        move_uploaded_file($file['tmp_name'], $target);
    }

    $update = $conn->prepare('UPDATE alat SET kode_alat = ?, nama_alat = ?, kategori_id = ?, kondisi = ?, jumlah_stok = ?, gambar_alat = ?, deskripsi = ? WHERE id = ?');
    $update->bind_param('ssisissi', $kodeAlat, $namaAlat, $kategoriId, $kondisi, $jumlahStok, $gambarNama, $deskripsi, $id);

    if ($update->execute()) {
        setFlash('success', 'Data berhasil diperbarui');
    } else {
        setFlash('danger', 'Terjadi kesalahan saat memperbarui data');
    }

    $update->close();
    redirect('/pages/alat/index.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Edit Alat</h2>
    </div>

    <form method="POST" enctype="multipart/form-data" action="/pages/alat/edit.php?id=<?php echo e($id); ?>" class="form-box">
        <div class="form-grid">
            <div class="form-group">
                <label>Kode Alat</label>
                <input type="text" name="kode_alat" value="<?php echo e($alat['kode_alat']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" value="<?php echo e($alat['nama_alat']); ?>" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kategori = $kategoriResult->fetch_assoc()): ?>
                        <option value="<?php echo e($kategori['id']); ?>" <?php echo ($kategori['id'] == $alat['kategori_id']) ? 'selected' : ''; ?>><?php echo e($kategori['nama_kategori']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi">
                    <?php foreach (['baik', 'rusak ringan', 'rusak berat'] as $k): ?>
                        <option value="<?php echo e($k); ?>" <?php echo ($k == $alat['kondisi']) ? 'selected' : ''; ?>><?php echo e($k); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" min="0" value="<?php echo e($alat['jumlah_stok']); ?>" required>
            </div>
            <div class="form-group">
                <label>Gambar Alat</label>
                <input type="file" name="gambar_alat" accept=".jpg,.jpeg,.png">
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"><?php echo e($alat['deskripsi'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="/pages/alat/index.php">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
