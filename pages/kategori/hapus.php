<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__, 2) . '/config/auth.php';

require_login();
$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);

try {
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('success', 'Kategori berhasil dihapus.');
} catch (PDOException $ex) {
    set_flash('danger', 'Kategori tidak dapat dihapus karena masih digunakan oleh data alat.');
}

header('Location: /kategori');
exit;
