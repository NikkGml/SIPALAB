<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        // Periksa apakah kategori masih digunakan oleh data alat
        $check = $conn->prepare('SELECT COUNT(*) AS total FROM alat WHERE kategori_id = ?');
        $check->bind_param('i', $id);
        $check->execute();
        $total = (int) ($check->get_result()->fetch_assoc()['total'] ?? 0);
        $check->close();

        if ($total > 0) {
            setFlash('danger', 'Data kategori tidak dapat dihapus karena masih digunakan oleh data alat.');
        } else {
            $stmt = $conn->prepare('DELETE FROM kategori_alat WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                setFlash('success', 'Data kategori berhasil dihapus.');
            } else {
                setFlash('danger', 'Terjadi kesalahan saat menghapus data.');
            }
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1451) {
            setFlash('danger', 'Data kategori tidak dapat dihapus karena masih digunakan oleh data alat.');
        } else {
            setFlash('danger', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
redirect('/pages/kategori/index.php');

