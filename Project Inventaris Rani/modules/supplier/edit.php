<?php
// modules/supplier/edit.php
require_once '../../includes/auth_check.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID supplier tidak valid!";
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM supplier WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    
    if (!$data) {
        $_SESSION['error'] = "Data supplier tidak ditemukan!";
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error database: " . $e->getMessage();
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_supplier']);
    $kontak = trim($_POST['kontak']);
    $alamat = trim($_POST['alamat']);

    if ($nama === '' || $kontak === '' || $alamat === '') {
        $error = "Semua kolom form wajib diisi!";
    } else {
        try {
            $update = $pdo->prepare("UPDATE supplier SET nama_supplier=?, kontak=?, alamat=? WHERE id=?");
            $update->execute([$nama, $kontak, $alamat, $id]);
            
            $_SESSION['success'] = "Data supplier berhasil diperbarui!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}

require_once '../../includes/header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-edit" style="color: var(--warning); margin-right: 10px;"></i> Edit Data Supplier</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form id="formBarang" method="POST" action="">
        <div class="form-group">
            <label>Nama Supplier / Perusahaan <span class="text-danger">*</span></label>
            <input type="text" name="nama_supplier" class="form-control" value="<?php echo htmlspecialchars($_POST['nama_supplier'] ?? $data['nama_supplier']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Kontak / No. Telepon <span class="text-danger">*</span></label>
            <input type="text" name="kontak" class="form-control" value="<?php echo htmlspecialchars($_POST['kontak'] ?? $data['kontak']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Alamat Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="alamat" class="form-control" value="<?php echo htmlspecialchars($_POST['alamat'] ?? $data['alamat']); ?>" required>
        </div>
        
        <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
        
        <button type="submit" class="btn btn-warning" style="color:#fff;"><i class="fas fa-check-circle"></i> Perbarui Data</button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
