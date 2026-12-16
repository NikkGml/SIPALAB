<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$kategoriResult = $conn->query('SELECT * FROM kategori_alat ORDER BY nama_kategori ASC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeAlat = trim($_POST['kode_alat'] ?? '');
    $namaAlat = trim($_POST['nama_alat'] ?? '');
    $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
    $kondisi = $_POST['kondisi'] ?? 'baik';
    $jumlahStok = (int) ($_POST['jumlah_stok'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($kodeAlat === '' || $namaAlat === '' || $kategoriId <= 0) {
        setFlash('danger', 'Kode alat, nama alat, dan kategori wajib diisi.');
        redirect('/pages/alat/tambah.php');
    }

    if ($jumlahStok < 0) {
        setFlash('danger', 'Stok tidak boleh kurang dari 0.');
        redirect('/pages/alat/tambah.php');
    }

    $checkKode = $conn->prepare('SELECT id FROM alat WHERE kode_alat = ?');
    $checkKode->bind_param('s', $kodeAlat);
    $checkKode->execute();
    if ($checkKode->get_result()->fetch_assoc()) {
        setFlash('danger', 'Kode alat sudah digunakan.');
        redirect('/pages/alat/tambah.php');
    }
    $checkKode->close();

    $gambarNama = null;
    if (!empty($_FILES['gambar_alat']['name'])) {
        $file = $_FILES['gambar_alat'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            setFlash('danger', 'Gambar hanya diperbolehkan format jpg, jpeg, atau png.');
            redirect('/pages/alat/tambah.php');
        }

        $folder = __DIR__ . '/../../assets/images/alat';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $gambarNama = 'assets/images/alat/' . time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $file['name']);
        $target = __DIR__ . '/../../' . $gambarNama;
        move_uploaded_file($file['tmp_name'], $target);
    }

    $stmt = $conn->prepare('INSERT INTO alat (kode_alat, nama_alat, kategori_id, kondisi, jumlah_stok, gambar_alat, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssisiss', $kodeAlat, $namaAlat, $kategoriId, $kondisi, $jumlahStok, $gambarNama, $deskripsi);

    if ($stmt->execute()) {
        setFlash('success', 'Data berhasil ditambahkan');
    } else {
        setFlash('danger', 'Terjadi kesalahan saat menyimpan data');
    }

    $stmt->close();
    redirect('/pages/alat/index.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Tambah Alat</h2>
    </div>

    <form method="POST" enctype="multipart/form-data" action="/pages/alat/tambah.php" class="form-box">
        <div class="form-grid">
            <div class="form-group">
                <label>Kode Alat</label>
                <input type="text" name="kode_alat" required>
            </div>
            <div class="form-group">
                <label>Nama Alat</label>
                <input type="text" name="nama_alat" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kategori = $kategoriResult->fetch_assoc()): ?>
                        <option value="<?php echo e($kategori['id']); ?>"><?php echo e($kategori['nama_kategori']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi">
                    <option value="baik">baik</option>
                    <option value="rusak ringan">rusak ringan</option>
                    <option value="rusak berat">rusak berat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" min="0" value="1" required>
            </div>
            <div class="form-group">
                <label>Gambar Alat</label>
                <input type="file" name="gambar_alat" accept=".jpg,.jpeg,.png">
            </div>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a class="btn btn-secondary" href="/pages/alat/index.php">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
