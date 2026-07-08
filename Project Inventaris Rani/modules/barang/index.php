<?php
// modules/barang/index.php
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';

// Mengambil data barang beserta nama kategorinya menggunakan operasi JOIN
$query = "SELECT b.*, k.nama_kategori 
          FROM barang b 
          LEFT JOIN kategori k ON b.id_kategori = k.id 
          ORDER BY b.id DESC";
try {
    $stmt = $pdo->query($query);
    $barangList = $stmt->fetchAll();
} catch (PDOException $e) {
    $barangList = [];
    $_SESSION['error'] = "Gagal mengambil data dari database.";
}
?>

<div class="page-header">
    <h2><i class="fas fa-boxes" style="color: var(--primary); margin-right: 10px;"></i> Data Barang Inventaris</h2>
    <a href="tambah.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah Barang</a>
</div>

<!-- Menampilkan pesan sukses / error jika ada (berasal dari session Flash Message) -->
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
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama / Merk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($barangList) > 0): ?>
                    <?php $no = 1; foreach($barangList as $row): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong style="color: var(--dark);"><?php echo htmlspecialchars($row['kode_barang']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td>
                            <span style="background: #e2e8f0; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500;">
                                <?php echo htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="background: #e2e8f0; color: #475569;"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['satuan_pakai'] ?? 'Unit'); ?></span>
                        </td>
                        <td><strong style="font-size: 1.1rem; color: var(--dark);"><?php echo (int)$row['stok']; ?></strong> <small style="color: var(--text-muted);"><?php echo htmlspecialchars($row['satuan_pakai'] ?? 'Unit'); ?></small></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit Data"><i class="fas fa-edit"></i></a>
                            <!-- Tombol hapus sekarang memanggil class btn-delete untuk memicu Custom Modal JS -->
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-delete" data-name="<?php echo htmlspecialchars($row['nama_barang']); ?>" title="Hapus Data"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 40px 20px;">
                            <i class="fas fa-box-open" style="font-size: 40px; color: var(--border); margin-bottom: 15px;"></i>
                            <p style="color: var(--text-muted);">Belum ada data barang. Silakan tambah data baru.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
