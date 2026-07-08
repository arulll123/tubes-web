<?php
// modules/barang_keluar/index.php
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';

$query = "SELECT bk.*, b.nama_barang, b.kode_barang, u.nama_lengkap as petugas 
          FROM barang_keluar bk
          JOIN barang b ON bk.id_barang = b.id
          JOIN users u ON bk.id_user = u.id
          ORDER BY bk.tanggal_keluar DESC, bk.id DESC";
try {
    $stmt = $pdo->query($query);
    $dataList = $stmt->fetchAll();
} catch (PDOException $e) {
    $dataList = [];
    $_SESSION['error'] = "Gagal mengambil data: " . $e->getMessage();
}
?>

<div class="page-header">
    <h2><i class="fas fa-arrow-circle-up" style="color: var(--warning); margin-right: 10px;"></i> Riwayat Barang Keluar</h2>
    <a href="tambah.php" class="btn btn-warning" style="color: #fff;"><i class="fas fa-plus-circle"></i> Input Barang Keluar</a>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="card">
    <div style="margin-bottom: 15px;">
        <input type="text" class="form-control live-search" placeholder="🔍 Ketik untuk memfilter tabel..." style="max-width: 300px;">
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Tujuan / Peminjam</th>
                    <th>Jumlah</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($dataList) > 0): ?>
                    <?php foreach($dataList as $row): ?>
                    <tr>
                        <td><?php echo date('d-m-Y H:i', strtotime($row['tanggal_keluar'])); ?></td>
                        <td><strong style="color: var(--dark);"><?php echo htmlspecialchars($row['nama_barang']); ?></strong> <br><small class="text-muted"><?php echo htmlspecialchars($row['kode_barang']); ?></small></td>
                        <td><?php echo htmlspecialchars($row['nama_tujuan']); ?></td>
                        <td><strong style="color: var(--danger); font-size: 1.1rem;">-<?php echo (int)$row['jumlah']; ?></strong></td>
                        <td><?php echo htmlspecialchars($row['petugas']); ?></td>
                        <td><?php echo htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 40px 20px;">
                            <i class="fas fa-box-open" style="font-size: 40px; color: var(--border); margin-bottom: 15px;"></i>
                            <p style="color: var(--text-muted);">Belum ada riwayat barang keluar.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
