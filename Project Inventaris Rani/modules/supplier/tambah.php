<?php
// modules/supplier/tambah.php
require_once '../../includes/auth_check.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_supplier']);
    $kontak = trim($_POST['kontak']);
    $alamat = trim($_POST['alamat']);

    if ($nama === '' || $kontak === '' || $alamat === '') {
        $error = "Semua kolom form wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO supplier (nama_supplier, kontak, alamat) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $kontak, $alamat]);
            
            $_SESSION['success'] = "Data supplier berhasil ditambahkan ke sistem!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem saat menyimpan data: " . $e->getMessage();
        }
    }
}

require_once '../../includes/header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-plus-circle" style="color: var(--primary); margin-right: 10px;"></i> Tambah Supplier Baru</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form id="formBarang" method="POST" action="">
        <div class="form-group">
            <label>Nama Supplier / Perusahaan <span class="text-danger">*</span></label>
            <input type="text" name="nama_supplier" class="form-control" placeholder="Contoh: PT Teknologi Nusantara" value="<?php echo htmlspecialchars($_POST['nama_supplier'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Kontak / No. Telepon <span class="text-danger">*</span></label>
            <input type="text" name="kontak" class="form-control" placeholder="Contoh: 08123456789" value="<?php echo htmlspecialchars($_POST['kontak'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Alamat Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Sudirman No. 10" value="<?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?>" required>
        </div>
        
        <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
        
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data Supplier</button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
