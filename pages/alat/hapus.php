<?php
require_once __DIR__ . '/../../includes/functions.php';
requireLogin();

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        // Periksa apakah alat masih tercatat dalam transaksi peminjaman
        $check = $conn->prepare('SELECT COUNT(*) AS total FROM detail_peminjaman WHERE alat_id = ?');
        $check->bind_param('i', $id);
        $check->execute();
        $total = (int) ($check->get_result()->fetch_assoc()['total'] ?? 0);
        $check->close();

        if ($total > 0) {
            setFlash('danger', 'Data alat tidak dapat dihapus karena masih tercatat dalam riwayat transaksi peminjaman.');
        } else {
            $stmt = $conn->prepare('DELETE FROM alat WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                setFlash('success', 'Data alat berhasil dihapus.');
            } else {
                setFlash('danger', 'Terjadi kesalahan saat menghapus data.');
            }
            $stmt->close();
        }
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1451) {
            setFlash('danger', 'Data alat tidak dapat dihapus karena masih tercatat dalam riwayat transaksi peminjaman.');
        } else {
            setFlash('danger', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
redirect('/pages/alat/index.php');

