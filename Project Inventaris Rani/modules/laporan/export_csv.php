<?php
// modules/laporan/export_csv.php
require_once '../../config/config.php';
session_start();

// Pengecekan RBAC murni backend (tanpa HTML)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Manajer') {
    die("Akses Ditolak: Anda tidak memiliki izin untuk mengekspor data.");
}

$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_sampai = $_GET['tgl_sampai'] ?? '';

$params = [];
$whereClause = "";

// Jika ada filter tanggal
if ($tgl_mulai && $tgl_sampai) {
    $whereClause = " WHERE DATE(tanggal) BETWEEN ? AND ? ";
    $params[] = $tgl_mulai;
    $params[] = $tgl_sampai;
}

// Query sama seperti di laporan index
$query = "SELECT * FROM (
            SELECT 
                bm.tanggal_masuk AS tanggal,
                'Masuk' AS tipe,
                b.nama_barang,
                b.kode_barang,
                bm.jumlah,
                s.nama_supplier AS relasi,
                u.nama_lengkap AS petugas,
                bm.keterangan
            FROM barang_masuk bm
            JOIN barang b ON bm.id_barang = b.id
            JOIN supplier s ON bm.id_supplier = s.id
            JOIN users u ON bm.id_user = u.id

            UNION ALL

            SELECT 
                bk.tanggal_keluar AS tanggal,
                'Keluar' AS tipe,
                b.nama_barang,
                b.kode_barang,
                bk.jumlah,
                bk.nama_tujuan AS relasi,
                u.nama_lengkap AS petugas,
                bk.keterangan
            FROM barang_keluar bk
            JOIN barang b ON bk.id_barang = b.id
            JOIN users u ON bk.id_user = u.id
          ) AS riwayat 
          $whereClause
          ORDER BY tanggal DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $data = $stmt->fetchAll();
    
    // Set Header untuk memaksa download file sebagai CSV
    $filename = "Laporan_Inventaris_" . date('Y-m-d_H-i') . ".csv";
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    // Buka file output php
    $output = fopen('php://output', 'w');
    
    // Tulis baris pertama (Header Kolom)
    fputcsv($output, ['Tanggal Transaksi', 'Tipe', 'Kode Barang', 'Nama Barang', 'Qty', 'Supplier / Tujuan', 'Petugas', 'Keterangan']);
    
    // Looping data dan masukkan ke baris CSV
    foreach ($data as $row) {
        fputcsv($output, [
            date('Y-m-d H:i', strtotime($row['tanggal'])),
            $row['tipe'],
            $row['kode_barang'],
            $row['nama_barang'],
            $row['jumlah'],
            $row['relasi'],
            $row['petugas'],
            $row['keterangan']
        ]);
    }
    
    fclose($output);
    exit;

} catch (PDOException $e) {
    die("Terjadi kesalahan database: " . $e->getMessage());
}
?>
