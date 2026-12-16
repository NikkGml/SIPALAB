<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/pages/peminjaman/index.php');
}

$peminjamId = (int) ($_POST['peminjam_id'] ?? 0);
$userId = (int) $_SESSION['user_id'];
$tanggalPinjam = $_POST['tanggal_pinjam'] ?? '';
$tanggalKembaliRencana = $_POST['tanggal_kembali_rencana'] ?? '';
$alatIds = $_POST['alat_id'] ?? [];
$jumlahs = $_POST['jumlah'] ?? [];

if ($peminjamId <= 0 || $tanggalPinjam === '' || $tanggalKembaliRencana === '' || empty($alatIds)) {
    setFlash('danger', 'Semua data peminjaman wajib diisi.');
    redirect('/pages/peminjaman/tambah.php');
}

if (strtotime($tanggalKembaliRencana) < strtotime($tanggalPinjam)) {
    setFlash('danger', 'Tanggal kembali rencana tidak boleh lebih kecil dari tanggal pinjam.');
    redirect('/pages/peminjaman/tambah.php');
}

$validItems = [];
foreach ($alatIds as $index => $alatId) {
    $jumlah = (int) ($jumlahs[$index] ?? 0);
    if ((int) $alatId <= 0 || $jumlah < 1) {
        setFlash('danger', 'Jumlah alat harus valid dan lebih dari 0.');
        redirect('/pages/peminjaman/tambah.php');
    }

    $alatStmt = $conn->prepare('SELECT id, nama_alat, jumlah_stok FROM alat WHERE id = ?');
    $alatStmt->bind_param('i', $alatId);
    $alatStmt->execute();
    $alat = $alatStmt->get_result()->fetch_assoc();
    $alatStmt->close();

    if (!$alat) {
        setFlash('danger', 'Alat tidak ditemukan.');
        redirect('/pages/peminjaman/tambah.php');
    }

    if ($alat['jumlah_stok'] < $jumlah) {
        setFlash('danger', 'Stok alat ' . $alat['nama_alat'] . ' tidak cukup.');
        redirect('/pages/peminjaman/tambah.php');
    }

    $validItems[] = ['alat_id' => (int) $alatId, 'jumlah' => $jumlah];
}

$conn->begin_transaction();

try {
    $insertPeminjaman = $conn->prepare('INSERT INTO peminjaman (peminjam_id, user_id, tanggal_pinjam, tanggal_kembali_rencana, status) VALUES (?, ?, ?, ?, "dipinjam")');
    $insertPeminjaman->bind_param('iiss', $peminjamId, $userId, $tanggalPinjam, $tanggalKembaliRencana);

    if (!$insertPeminjaman->execute()) {
        throw new Exception('Gagal menambahkan peminjaman');
    }

    $peminjamanIdBaru = $conn->insert_id;
    $insertPeminjaman->close();

    foreach ($validItems as $item) {
        $detailStmt = $conn->prepare('INSERT INTO detail_peminjaman (peminjaman_id, alat_id, jumlah) VALUES (?, ?, ?)');
        $detailStmt->bind_param('iii', $peminjamanIdBaru, $item['alat_id'], $item['jumlah']);
        if (!$detailStmt->execute()) {
            throw new Exception('Gagal menyimpan detail peminjaman');
        }
        $detailStmt->close();

        $updateStok = $conn->prepare('UPDATE alat SET jumlah_stok = jumlah_stok - ? WHERE id = ? AND jumlah_stok >= ?');
        $updateStok->bind_param('iii', $item['jumlah'], $item['alat_id'], $item['jumlah']);
        if (!$updateStok->execute() || $updateStok->affected_rows !== 1) {
            throw new Exception('Stok alat tidak mencukupi atau gagal diperbarui');
        }
        $updateStok->close();
    }

    $conn->commit();
    setFlash('success', 'Data berhasil ditambahkan');
    redirect('/pages/peminjaman/index.php');
} catch (Exception $e) {
    $conn->rollback();
    setFlash('danger', 'Terjadi kesalahan saat menyimpan data');
    redirect('/pages/peminjaman/tambah.php');
}
