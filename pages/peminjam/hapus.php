<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';

require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

try {
    $stmt = $pdo->prepare("DELETE FROM peminjam WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Data peminjam berhasil dihapus.');
} catch (PDOException $ex) {
    set_flash('danger', 'Peminjam tidak dapat dihapus karena masih memiliki riwayat transaksi.');
}

header('Location: /peminjam');
exit;
