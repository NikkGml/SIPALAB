<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nisNip = trim($_POST['nis_nip'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $kelasJabatan = trim($_POST['kelas_jabatan'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');

    if ($nisNip === '' || $nama === '' || $kelasJabatan === '') {
        setFlash('danger', 'NIS/NIP, nama, dan kelas/jabatan wajib diisi.');
        redirect('/pages/peminjam/tambah.php');
    }

    $checkNis = $conn->prepare('SELECT id FROM peminjam WHERE nis_nip = ?');
    $checkNis->bind_param('s', $nisNip);
    $checkNis->execute();
    if ($checkNis->get_result()->fetch_assoc()) {
        setFlash('danger', 'NIS/NIP sudah terdaftar.');
        redirect('/pages/peminjam/tambah.php');
    }
    $checkNis->close();

    $stmt = $conn->prepare('INSERT INTO peminjam (nis_nip, nama, kelas_jabatan, no_hp) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $nisNip, $nama, $kelasJabatan, $noHp);

    if ($stmt->execute()) {
        setFlash('success', 'Data berhasil ditambahkan');
    } else {
        setFlash('danger', 'Terjadi kesalahan saat menyimpan data');
    }

    $stmt->close();
    redirect('/pages/peminjam/index.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="content-box">
    <div class="page-header">
        <h2>Tambah Peminjam</h2>
    </div>

    <form method="POST" action="/pages/peminjam/tambah.php" class="form-box">
        <div class="form-grid">
            <div class="form-group">
                <label>NIS/NIP</label>
                <input type="text" name="nis_nip" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>Kelas / Jabatan</label>
                <input type="text" name="kelas_jabatan" required>
            </div>
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" maxlength="15">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a class="btn btn-secondary" href="/pages/peminjam/index.php">Kembali</a>
    </form>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
