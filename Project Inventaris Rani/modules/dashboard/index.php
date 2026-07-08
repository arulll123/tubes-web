<?php
// modules/dashboard/index.php
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';

// Menghitung statistik untuk ditampilkan di dashboard
try {
    // Pastikan hanya menghitung barang & kategori yang statusnya aktif (soft deletes)
    $stmtBarang = $pdo->query("SELECT COUNT(*) as total FROM barang WHERE status_aktif = 1");
    $totalBarang = $stmtBarang->fetch()['total'];
    
    $stmtKategori = $pdo->query("SELECT COUNT(*) as total FROM kategori WHERE status_aktif = 1");
    $totalKategori = $stmtKategori->fetch()['total'];

    // Menghitung stok kritis (stok di bawah 5)
    $stmtKritis = $pdo->query("SELECT COUNT(*) as total FROM barang WHERE stok < 5 AND status_aktif = 1");
    $totalKritis = $stmtKritis->fetch()['total'];

    // Mengambil 5 aktivitas terakhir dari log_aktivitas
    $stmtLog = $pdo->query("SELECT l.*, u.nama_lengkap FROM log_aktivitas l JOIN users u ON l.id_user = u.id ORDER BY l.id DESC LIMIT 5");
    $logList = $stmtLog->fetchAll();

    // Mengambil barang dengan stok menipis untuk peringatan
    $stmtWarning = $pdo->query("SELECT nama_barang, stok FROM barang WHERE stok < 5 AND status_aktif = 1 ORDER BY stok ASC LIMIT 5");
    $warningList = $stmtWarning->fetchAll();

    // Mengambil barang yang akan kedaluwarsa dalam 7 hari ke depan
    $stmtExp = $pdo->query("SELECT b.nama_barang, bm.tgl_kedaluwarsa, DATEDIFF(bm.tgl_kedaluwarsa, CURDATE()) as sisa_hari 
                            FROM barang_masuk bm 
                            JOIN barang b ON bm.id_barang = b.id 
                            WHERE bm.tgl_kedaluwarsa IS NOT NULL 
                            AND DATEDIFF(bm.tgl_kedaluwarsa, CURDATE()) <= 7 
                            AND DATEDIFF(bm.tgl_kedaluwarsa, CURDATE()) >= 0
                            ORDER BY sisa_hari ASC LIMIT 5");
    $expiredList = $stmtExp->fetchAll();

} catch (PDOException $e) {
    $totalBarang = 0;
    $totalKategori = 0;
    $totalKritis = 0;
    $logList = [];
    $warningList = [];
    $expiredList = [];
}
?>

<div class="page-header">
    <h2>Dashboard Utama</h2>
</div>

<!-- Welcome Message (Diperkecil dan diperhalus) -->
<div class="card" style="margin-bottom: 25px; padding: 15px 25px;">
    <h3 style="font-size: 1.1rem; color: var(--primary);">Selamat Datang di Sistem Inventaris Kedai Kopi!</h3>
    <p style="margin-top: 5px; color: var(--text-muted); font-size: 0.9rem;">
        Kelola bahan baku, catat pergerakan stok, dan pantau persediaan secara <em>real-time</em> dengan mudah.
    </p>
</div>

<!-- Styling Khusus Dashboard Modifikasi CSS Internal -->
<style>
.stat-card {
    background: var(--white);
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(62, 39, 35, 0.04);
    border: 1px solid rgba(230, 218, 206, 0.4);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(62, 39, 35, 0.08);
}
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
.stat-icon.primary { background: rgba(139, 90, 43, 0.1); color: var(--primary); }
.stat-icon.warning { background: rgba(245, 158, 11, 0.15); color: var(--warning); }
.stat-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

.stat-info h3 { font-size: 0.85rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-number { font-size: 2rem; font-weight: 800; color: var(--dark); margin-top: 2px; }

.dashboard-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
    margin-top: 25px;
}
@media (max-width: 992px) {
    .dashboard-layout { grid-template-columns: 1fr; }
}

.warning-list { list-style: none; padding: 0; }
.warning-list li {
    padding: 14px 15px;
    border-bottom: 1px dashed var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.95rem;
    transition: background 0.3s;
}
.warning-list li:hover { background: #fdfbf9; }
.warning-list li:last-child { border-bottom: none; }
.warning-list li .stok-badge {
    background: #fef2f2;
    color: #ef4444;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.8rem;
    border: 1px solid rgba(239, 68, 68, 0.2);
}
</style>

<!-- Modern Cards for Metrics -->
<div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
    <div class="stat-card">
        <div class="stat-icon primary"><i class="fas fa-boxes"></i></div>
        <div class="stat-info">
            <h3>Total Barang Aktif</h3>
            <p class="stat-number"><?php echo $totalBarang; ?></p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning"><i class="fas fa-tags"></i></div>
        <div class="stat-info">
            <h3>Kategori Bahan</h3>
            <p class="stat-number"><?php echo $totalKategori; ?></p>
        </div>
    </div>

    <div class="stat-card" style="border: 1px solid rgba(239, 68, 68, 0.2);">
        <div class="stat-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info">
            <h3>Stok Kritis</h3>
            <p class="stat-number" style="color: var(--danger);"><?php echo $totalKritis; ?></p>
        </div>
    </div>
</div>

<div class="dashboard-layout">
    <!-- Aktivitas Terakhir (Tabel HTML) -->
    <div class="card" style="padding: 25px;">
        <h3 style="margin-bottom: 20px; font-size: 1.2rem; color: var(--dark); border-bottom: 2px solid var(--border); padding-bottom: 12px;">
            <i class="fas fa-history" style="color: var(--primary); margin-right: 8px;"></i> Aktivitas Terakhir
        </h3>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aksi</th>
                        <th>Pelaku</th>
                        <th>Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($logList) > 0): ?>
                        <?php foreach($logList as $log): ?>
                        <tr>
                            <td style="font-size: 0.85rem; color: var(--text-muted);"><?php echo date('d M H:i', strtotime($log['created_at'])); ?></td>
                            <td>
                                <?php if($log['aksi'] == 'Barang Masuk'): ?>
                                    <span class="badge badge-success"><i class="fas fa-arrow-down"></i> Masuk</span>
                                <?php elseif($log['aksi'] == 'Barang Keluar'): ?>
                                    <span class="badge badge-warning" style="color:#fff;"><i class="fas fa-arrow-up"></i> Keluar</span>
                                <?php else: ?>
                                    <span class="badge" style="background:#e2e8f0; color:#475569;"><?php echo htmlspecialchars($log['aksi']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($log['nama_lengkap']); ?></strong></td>
                            <td style="white-space: normal; min-width: 250px; font-size: 0.9rem; color: var(--text-main);">
                                <?php echo htmlspecialchars($log['detail_perubahan']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center" style="padding: 30px; color: var(--text-muted);">
                                <i class="fas fa-wind" style="font-size: 24px; margin-bottom: 10px; opacity: 0.5;"></i><br>
                                Belum ada riwayat aktivitas tercatat.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Peringatan Stok (List) -->
    <div class="card" style="padding: 25px; align-self: start;">
        <h3 style="margin-bottom: 20px; font-size: 1.2rem; color: var(--dark); border-bottom: 2px solid var(--border); padding-bottom: 12px;">
            <i class="fas fa-bell" style="color: var(--danger); margin-right: 8px;"></i> Peringatan Stok
        </h3>
        
        <?php if(count($warningList) > 0): ?>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">Segera lakukan restock untuk barang berikut:</p>
            <ul class="warning-list">
                <?php foreach($warningList as $warn): ?>
                <li>
                    <span style="font-weight: 500; color: var(--dark);"><?php echo htmlspecialchars($warn['nama_barang']); ?></span>
                    <span class="stok-badge">Sisa <?php echo (int)$warn['stok']; ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div style="text-align: center; padding: 40px 10px; color: var(--success);">
                <i class="fas fa-check-circle" style="font-size: 45px; margin-bottom: 15px; opacity: 0.6;"></i>
                <p style="font-weight: 500;">Semua stok bahan baku aman!</p>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 5px;">Tidak ada barang dengan stok di bawah 5.</p>
            </div>
        <?php endif; ?>
        
        <!-- Peringatan Kedaluwarsa (List) -->
        <h3 style="margin-top: 35px; margin-bottom: 20px; font-size: 1.2rem; color: var(--dark); border-bottom: 2px solid var(--border); padding-bottom: 12px;">
            <i class="fas fa-calendar-times" style="color: #f97316; margin-right: 8px;"></i> Peringatan Kedaluwarsa
        </h3>
        
        <?php if(count($expiredList) > 0): ?>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">Bahan baku mendekati masa expired (<= 7 hari):</p>
            <ul class="warning-list">
                <?php foreach($expiredList as $exp): ?>
                <li>
                    <span style="font-weight: 500; color: var(--dark);"><?php echo htmlspecialchars($exp['nama_barang']); ?></span>
                    <span class="stok-badge" style="background:#fff7ed; color:#ea580c; border-color: rgba(234, 88, 12, 0.2);">
                        Sisa <?php echo $exp['sisa_hari']; ?> Hari
                    </span>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div style="text-align: center; padding: 30px 10px; color: var(--success);">
                <i class="fas fa-shield-alt" style="font-size: 40px; margin-bottom: 15px; opacity: 0.6;"></i>
                <p style="font-weight: 500;">Semua bahan baku aman!</p>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 5px;">Tidak ada barang yang mendekati kedaluwarsa.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
