<?php
// includes/auth_check.php
session_start();

// Load koneksi database
require_once __DIR__ . '/../config/config.php';

// 1. Pengecekan Login Dasar
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

// 2. SINKRONISASI SESSION (Otomatis memperbaiki session lama)
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'Admin') $_SESSION['role'] = 'Manajer';
    if ($_SESSION['role'] === 'Asisten') $_SESSION['role'] = 'Barista';
}

// 3. PROTEKSI RBAC (Role-Based Access Control) GLOBAL
// Mendapatkan path file yang sedang diakses saat ini
$current_page = $_SERVER['PHP_SELF'];

// Jika user yang login BUKAN Manajer (berarti Barista)
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'Manajer') {
    
    // Pengecualian: Barista diizinkan masuk ke halaman Dashboard, Form Barang Keluar, dan file API/proses logout
    $is_dashboard = strpos($current_page, 'dashboard/index.php') !== false;
    $is_form_keluar = strpos($current_page, 'barang_keluar/tambah.php') !== false;
    
    // Jika mencoba mengakses halaman di luar pengecualian di atas
    if (!$is_dashboard && !$is_form_keluar) {
        // Set pesan error
        $_SESSION['error'] = "Akses Ditolak: Halaman ini hanya dapat diakses oleh Manajer Kedai.";
        // Paksa kembali (redirect) ke Dashboard
        header("Location: ../../modules/dashboard/index.php");
        exit; // Hentikan eksekusi skrip halaman tersebut
    }
}
?>
