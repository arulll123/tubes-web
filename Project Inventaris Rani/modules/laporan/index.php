<?php
// modules/laporan/index.php
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';

// Menangkap parameter rentang tanggal dari form filter
$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_sampai = $_GET['tgl_sampai'] ?? '';

$params = [];
$whereClause = "";

// Jika user men-submit filter tanggal
if ($tgl_mulai && $tgl_sampai) {
    // Menambahkan filter rentang waktu
    $whereClause = " WHERE DATE(tanggal) BETWEEN ? AND ? ";
    $params[] = $tgl_mulai;
    $params[] = $tgl_sampai;
}

// Menggabungkan (UNION) riwayat Barang Masuk dan Barang Keluar menjadi satu tabel virtual ('riwayat')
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
    $laporanList = $stmt->fetchAll();
} catch (PDOException $e) {
    $laporanList = [];
    $_SESSION['error'] = "Gagal mengambil data laporan: " . $e->getMessage();
}
?>

<style>
/* CSS khusus untuk mengoptimalkan tampilan saat di-print / simpan PDF */
@media print {
    /* Sembunyikan elemen yang tidak perlu dicetak (navigasi, tombol, form) */
    .sidebar, .topbar, .btn, .filter-form, .menu-toggle, .hide-on-print { display: none !important; }
    
    /* Maksimalkan lebar konten utama */
    .main-content { margin-left: 0 !important; width: 100% !important; }
    .content-wrapper { padding: 0 !important; }
    
    /* Hilangkan bayangan & border agar hemat tinta */
    .card { box-shadow: none !important; border: 0 !important; padding: 0 !important; }
    body { background-color: #fff !important; color: #000 !important; }
    
    /* Garis tabel dipertegas */
    .table th, .table td { border: 1px solid #ccc !important; padding: 8px !important; }
    .table th { background-color: #f0f0f0 !important; -webkit-print-color-adjust: exact; }
    
    /* Tampilkan header judul laporan khusus print */
    .print-header { display: block !important; text-align: center; margin-bottom: 25px; border-bottom: 2px solid #000; padding-bottom: 10px; }
}

/* Menyembunyikan judul laporan saat di tampilan layar biasa */
.print-header { display: none; }

/* Styling form filter */
.filter-form { 
    background: #f8fafc; padding: 15px 20px; border-radius: 8px; border: 1px solid var(--border); 
    margin-bottom: 25px; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; 
}
</style>

<div class="page-header">
    <h2><i class="fas fa-file-invoice" style="color: var(--primary); margin-right: 10px;"></i> Laporan Inventaris</h2>
    
    <div style="display: flex; gap: 10px;">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak PDF / Laporan</button>
        <a href="export_csv.php?tgl_mulai=<?php echo urlencode($tgl_mulai); ?>&tgl_sampai=<?php echo urlencode($tgl_sampai); ?>" class="btn btn-success"><i class="fas fa-file-csv"></i> Export CSV</a>
    </div>
</div>

<div class="card">
    <!-- Form Filter Tanggal -->
    <form method="GET" action="" class="filter-form">
        <div class="form-group" style="margin-bottom: 0;">
            <label style="font-size: 13px; font-weight: 600;">Mulai Tanggal</label>
            <input type="date" name="tgl_mulai" class="form-control" value="<?php echo htmlspecialchars($tgl_mulai); ?>" required>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label style="font-size: 13px; font-weight: 600;">Sampai Tanggal</label>
            <input type="date" name="tgl_sampai" class="form-control" value="<?php echo htmlspecialchars($tgl_sampai); ?>" required>
        </div>
        <div style="margin-bottom: 0; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-secondary" style="height: 44px;"><i class="fas fa-filter"></i> Terapkan Filter</button>
            <?php if($tgl_mulai): ?>
                <a href="index.php" class="btn btn-danger" style="height: 44px; display: inline-flex; align-items: center;"><i class="fas fa-sync"></i> Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <div style="margin-bottom: 15px;" class="hide-on-print">
            <input type="text" class="form-control live-search" placeholder="🔍 Ketik untuk mencari di tabel..." style="max-width: 300px;">
        </div>
        
        <!-- Header Judul yang HANYA muncul saat dokumen di-print -->
        <div class="print-header">
            <h2 style="margin:0; font-size: 22px;">Laporan Rekapitulasi Inventaris Kedai Kopi</h2>
            <p style="margin:5px 0 0 0; font-size: 14px; color: #555;">
                Periode: <?php echo ($tgl_mulai && $tgl_sampai) ? date('d/m/Y', strtotime($tgl_mulai)) . ' s/d ' . date('d/m/Y', strtotime($tgl_sampai)) : 'Semua Waktu'; ?>
            </p>
        </div>
        
        <!-- Tabel Data -->
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal Transaksi</th>
                    <th>Tipe</th>
                    <th>Kode - Nama Barang</th>
                    <th>Supplier / Tujuan Peminjam</th>
                    <th>Qty</th>
                    <th>Petugas (Admin)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($laporanList) > 0): ?>
                    <?php foreach($laporanList as $row): ?>
                    <tr>
                        <td><?php echo date('d M Y - H:i', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <?php if($row['tipe'] == 'Masuk'): ?>
                                <span class="badge badge-success"><i class="fas fa-long-arrow-alt-down"></i> MASUK</span>
                            <?php else: ?>
                                <span class="badge badge-danger"><i class="fas fa-long-arrow-alt-up"></i> KELUAR</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['kode_barang']); ?></strong><br><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo htmlspecialchars($row['relasi']); ?></td>
                        <td><strong style="font-size: 1.1rem;"><?php echo (int)$row['jumlah']; ?></strong></td>
                        <td><?php echo htmlspecialchars($row['petugas']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 40px 20px;">
                            <i class="fas fa-folder-open" style="font-size: 40px; color: var(--border); margin-bottom: 15px;"></i>
                            <p style="color: var(--text-muted);">Tidak ada data transaksi yang ditemukan pada rentang waktu tersebut.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
