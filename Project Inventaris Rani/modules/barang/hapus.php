<?php
// modules/barang/hapus.php
require_once '../../includes/auth_check.php';

// Pastikan ID ada dan valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        // Eksekusi penghapusan (Delete)
        $stmt = $pdo->prepare("DELETE FROM barang WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['success'] = "Satu data barang berhasil dihapus dari sistem.";
    } catch (PDOException $e) {
        // Penanganan Error Tingkat Lanjut:
        // Kode 23000 adalah "Integrity constraint violation"
        // Artinya: Data ini tidak bisa dihapus karena sedang dipakai di tabel transaksi (FOREIGN KEY RESTRICT)
        if ($e->getCode() == 23000) {
            $_SESSION['error'] = "Data gagal dihapus! Barang ini memiliki histori riwayat peminjaman. Silakan hapus/sesuaikan data transaksi terlebih dahulu.";
        } else {
            // Tangkap error lainnya tanpa memperlihatkan fatal error PHP
            $_SESSION['error'] = "Terjadi kesalahan sistem saat menghapus data: " . $e->getMessage();
        }
    }
} else {
    $_SESSION['error'] = "Permintaan tidak valid.";
}

// Redirect kembali ke halaman tabel
header("Location: index.php");
exit;
?>
