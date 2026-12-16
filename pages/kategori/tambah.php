<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($namaKategori === '') {
        setFlash('danger', 'Nama kategori wajib diisi.');
        redirect('/pages/kategori/tambah.php');
    }

    $stmt = $conn->prepare('INSERT INTO kategori_alat (nama_kategori, deskripsi) VALUES (?, ?)');
    $stmt->bind_param('ss', $namaKategori, $deskripsi);

    if ($stmt->execute()) {
        setFlash('success', 'Data berhasil ditambahkan');
    } else {
        setFlash('danger', 'Terjadi kesalahan saat menyimpan data');
    }

    $stmt->close();
    redirect('/pages/kategori/index.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Tambah Kategori</h2>
    </div>

    <form method="POST" action="/pages/kategori/tambah.php" class="form-box">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" required>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a class="btn btn-secondary" href="/pages/kategori/index.php">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
