<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';

require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

try {
    $stmt = $pdo->prepare("DELETE FROM alat WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Data alat berhasil dihapus.');
} catch (PDOException $ex) {
    set_flash('danger', 'Alat tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
}

header('Location: /alat');
exit;
