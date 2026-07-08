<?php
// modules/supplier/hapus.php
require_once '../../includes/auth_check.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM supplier WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $_SESSION['success'] = "Data supplier berhasil dihapus dari sistem.";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $_SESSION['error'] = "Gagal dihapus! Supplier ini masih terhubung dengan riwayat transaksi Barang Masuk.";
        } else {
            $_SESSION['error'] = "Terjadi kesalahan sistem saat menghapus data: " . $e->getMessage();
        }
    }
} else {
    $_SESSION['error'] = "Permintaan tidak valid.";
}

header("Location: index.php");
exit;
?>
