<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/pages/pengembalian/index.php');
}

$peminjamanId = (int) ($_POST['peminjaman_id'] ?? 0);
$tanggalKembaliAktual = $_POST['tanggal_kembali_aktual'] ?? '';
$kondisiList = $_POST['kondisi'] ?? [];

if ($peminjamanId <= 0 || $tanggalKembaliAktual === '') {
    setFlash('danger', 'Tanggal pengembalian wajib diisi.');
    redirect('/pages/pengembalian/index.php');
}

$conn->begin_transaction();

try {
    $peminjamanStmt = $conn->prepare('SELECT * FROM peminjaman WHERE id = ?');
    $peminjamanStmt->bind_param('i', $peminjamanId);
    $peminjamanStmt->execute();
    $peminjaman = $peminjamanStmt->get_result()->fetch_assoc();
    $peminjamanStmt->close();

    if (!$peminjaman) {
        throw new Exception('Data peminjaman tidak ditemukan');
    }

    $detailStmt = $conn->prepare('SELECT * FROM detail_peminjaman WHERE peminjaman_id = ?');
    $detailStmt->bind_param('i', $peminjamanId);
    $detailStmt->execute();
    $details = $detailStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $detailStmt->close();

    foreach ($details as $detail) {
        $alatId = (int) $detail['alat_id'];
        $jumlah = (int) $detail['jumlah'];
        $kondisi = $kondisiList[$alatId] ?? 'baik';

        $updateDetail = $conn->prepare('UPDATE detail_peminjaman SET kondisi_saat_kembali = ? WHERE peminjaman_id = ? AND alat_id = ?');
        $updateDetail->bind_param('sii', $kondisi, $peminjamanId, $alatId);
        if (!$updateDetail->execute()) {
            throw new Exception('Gagal memperbarui kondisi alat');
        }
        $updateDetail->close();

        $updateAlat = $conn->prepare('UPDATE alat SET jumlah_stok = jumlah_stok + ?, kondisi = ? WHERE id = ?');
        $updateAlat->bind_param('isi', $jumlah, $kondisi, $alatId);
        if (!$updateAlat->execute()) {
            throw new Exception('Gagal mengembalikan stok alat');
        }
        $updateAlat->close();
    }

    $status = (strtotime($tanggalKembaliAktual) > strtotime($peminjaman['tanggal_kembali_rencana'])) ? 'terlambat' : 'dikembalikan';
    $updatePeminjaman = $conn->prepare('UPDATE peminjaman SET tanggal_kembali_aktual = ?, status = ? WHERE id = ?');
    $updatePeminjaman->bind_param('ssi', $tanggalKembaliAktual, $status, $peminjamanId);
    if (!$updatePeminjaman->execute()) {
        throw new Exception('Gagal memperbarui status peminjaman');
    }
    $updatePeminjaman->close();

    $conn->commit();
    setFlash('success', 'Pengembalian berhasil diproses');
    redirect('/pages/pengembalian/index.php');
} catch (Exception $e) {
    $conn->rollback();
    setFlash('danger', 'Terjadi kesalahan saat menyimpan data');
    redirect('/pages/pengembalian/index.php');
}
