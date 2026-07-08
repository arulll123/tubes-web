<?php
// config/config.php

$host = '127.0.0.1';
$dbname = 'db_inventaris_lab';
$username = 'root'; // Sesuaikan jika menggunakan username MySQL lain
$password = '';     // Sesuaikan jika menggunakan password MySQL lain

try {
    // Membuat koneksi ke MySQL menggunakan PDO Murni (PHP Data Objects)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Konfigurasi Error Handling: Ubah mode error menjadi Exception agar bisa ditangkap oleh try-catch
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Konfigurasi Fetch Mode: Secara default hasil query dikembalikan sebagai Array Asosiatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Menangkap error koneksi dan menghentikan eksekusi script dengan aman (tidak membocorkan struktur path file server)
    die("Koneksi database gagal. Error: " . $e->getMessage());
}
?>
