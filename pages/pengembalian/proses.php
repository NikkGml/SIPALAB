<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';

require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE id = ? AND status = 'Dipinjam'");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    set_flash('danger', 'Transaksi tidak ditemukan atau sudah dikembalikan.');
    header('Location: /pengembalian');
    exit;
}

$pdo->beginTransaction();
try {
    $updPinjam = $pdo->prepare("UPDATE peminjaman SET status = 'Dikembalikan', tanggal_kembali_aktual = ? WHERE id = ?");
    $updPinjam->execute([date('Y-m-d'), $id]);

    $updAlat = $pdo->prepare("UPDATE alat SET stok_tersedia = MIN(stok_total, stok_tersedia + ?) WHERE id = ?");
    $updAlat->execute([(int)$row['jumlah'], (int)$row['alat_id']]);

    $pdo->commit();
    set_flash('success', 'Alat untuk transaksi ' . $row['kode_pinjam'] . ' berhasil dikembalikan.');
} catch (Throwable $e) {
    $pdo->rollBack();
    set_flash('danger', 'Gagal memproses pengembalian.');
}

header('Location: /pengembalian');
exit;
