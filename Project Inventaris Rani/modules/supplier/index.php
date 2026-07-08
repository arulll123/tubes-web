<?php
// modules/supplier/index.php
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';

try {
    $stmt = $pdo->query("SELECT * FROM supplier ORDER BY id DESC");
    $supplierList = $stmt->fetchAll();
} catch (PDOException $e) {
    $supplierList = [];
    $_SESSION['error'] = "Gagal mengambil data: " . $e->getMessage();
}
?>

<div class="page-header">
    <h2><i class="fas fa-truck" style="color: var(--primary); margin-right: 10px;"></i> Data Supplier</h2>
    <a href="tambah.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah Supplier</a>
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
                    <th>No</th>
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($supplierList) > 0): ?>
                    <?php $no = 1; foreach($supplierList as $row): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong style="color: var(--dark);"><?php echo htmlspecialchars($row['nama_supplier']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['kontak']); ?></td>
                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" title="Edit Data"><i class="fas fa-edit"></i></a>
                            <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-delete" data-name="<?php echo htmlspecialchars($row['nama_supplier']); ?>" title="Hapus Data"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 40px 20px;">
                            <i class="fas fa-truck-loading" style="font-size: 40px; color: var(--border); margin-bottom: 15px;"></i>
                            <p style="color: var(--text-muted);">Belum ada data supplier. Silakan tambah data baru.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
