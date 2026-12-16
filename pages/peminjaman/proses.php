<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';

require_login();
$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /peminjaman');
    exit;
}

$peminjamId = (int)($_POST['peminjam_id'] ?? 0);
$alatId = (int)($_POST['alat_id'] ?? 0);
$jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
$tglPinjam = $_POST['tanggal_pinjam'] ?? date('Y-m-d');
$tglRencana = $_POST['tanggal_kembali_rencana'] ?? date('Y-m-d', strtotime('+3 days'));
$catatan = trim($_POST['catatan'] ?? '');

$stmtAlat = $pdo->prepare("SELECT * FROM alat WHERE id = ?");
$stmtAlat->execute([$alatId]);
$alat = $stmtAlat->fetch();

if (!$alat || $peminjamId <= 0) {
    set_flash('danger', 'Data peminjam atau alat tidak valid.');
    header('Location: /peminjaman/tambah');
    exit;
}

if ((int)$alat['stok_tersedia'] < $jumlah) {
    set_flash('danger', 'Stok tersedia tidak mencukupi (tersedia: ' . (int)$alat['stok_tersedia'] . ').');
    header('Location: /peminjaman/tambah');
    exit;
}

$kodePinjam = 'PJM-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

$pdo->beginTransaction();
try {
    $ins = $pdo->prepare("INSERT INTO peminjaman (kode_pinjam, peminjam_id, alat_id, jumlah, tanggal_pinjam, tanggal_kembali_rencana, status, catatan) VALUES (?, ?, ?, ?, ?, ?, 'Dipinjam', ?)");
    $ins->execute([$kodePinjam, $peminjamId, $alatId, $jumlah, $tglPinjam, $tglRencana, $catatan]);

    $upd = $pdo->prepare("UPDATE alat SET stok_tersedia = stok_tersedia - ? WHERE id = ?");
    $upd->execute([$jumlah, $alatId]);

    $pdo->commit();
    set_flash('success', 'Peminjaman ' . $kodePinjam . ' berhasil dicatat.');
} catch (Throwable $e) {
    $pdo->rollBack();
    set_flash('danger', 'Terjadi kesalahan saat menyimpan peminjaman.');
}

header('Location: /peminjaman');
exit;
