<?php
// modules/barang/edit.php
require_once '../../includes/auth_check.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID barang tidak valid!";
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
    $stmt->execute([$id]);
    $barang = $stmt->fetch();
    
    if (!$barang) {
        $_SESSION['error'] = "Data barang tidak ditemukan!";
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
    $kode = trim($_POST['kode_barang']);
    $nama = trim($_POST['nama_barang']);
    $id_kategori = trim($_POST['id_kategori']);
    $kondisi = trim($_POST['kondisi']);
    $stok = trim($_POST['stok']);

    // Validasi Sisi Server
    if ($kode === '' || $nama === '' || $id_kategori === '' || $kondisi === '' || $stok === '') {
        $error = "Semua kolom form wajib diisi!";
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = "Nilai stok tidak boleh negatif!";
    } else {
        try {
            $cek = $pdo->prepare("SELECT id FROM barang WHERE kode_barang = ? AND id != ?");
            $cek->execute([$kode, $id]);
            if ($cek->rowCount() > 0) {
                $error = "Kode barang sudah digunakan oleh barang lain!";
            } else {
                $update = $pdo->prepare("UPDATE barang SET kode_barang = ?, nama_barang = ?, id_kategori = ?, kondisi = ?, stok = ? WHERE id = ?");
                $update->execute([$kode, $nama, $id_kategori, $kondisi, $stok, $id]);
                
                $_SESSION['success'] = "Data barang berhasil diperbarui!";
                header("Location: index.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}

$kategoriList = $pdo->query("SELECT * FROM kategori")->fetchAll();
require_once '../../includes/header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-edit" style="color: var(--warning); margin-right: 10px;"></i> Edit Data Barang</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Menggunakan id="formBarang" untuk validasi Javascript -->
    <form id="formBarang" method="POST" action="">
        <div class="form-group">
            <label>Kode Barang <span class="text-danger">*</span></label>
            <input type="text" name="kode_barang" class="form-control" value="<?php echo htmlspecialchars($_POST['kode_barang'] ?? $barang['kode_barang']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Nama Barang <span class="text-danger">*</span></label>
            <input type="text" name="nama_barang" class="form-control" value="<?php echo htmlspecialchars($_POST['nama_barang'] ?? $barang['nama_barang']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Kategori <span class="text-danger">*</span></label>
            <select name="id_kategori" class="form-control" required>
                <?php foreach($kategoriList as $k): ?>
                    <?php 
                    $selected_kat = $_POST['id_kategori'] ?? $barang['id_kategori'];
                    $selected = ($selected_kat == $k['id']) ? 'selected' : ''; 
                    ?>
                    <option value="<?php echo $k['id']; ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Kondisi <span class="text-danger">*</span></label>
            <select name="kondisi" class="form-control" required>
                <?php $selected_kondisi = $_POST['kondisi'] ?? $barang['kondisi']; ?>
                <option value="Baik" <?php echo ($selected_kondisi == 'Baik') ? 'selected' : ''; ?>>Baik</option>
                <option value="Rusak" <?php echo ($selected_kondisi == 'Rusak') ? 'selected' : ''; ?>>Rusak</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Jumlah Stok <span class="text-danger">*</span></label>
            <!-- ID stok untuk validasi negatif -->
            <input type="number" id="stok" name="stok" class="form-control" min="0" value="<?php echo htmlspecialchars($_POST['stok'] ?? $barang['stok']); ?>" required>
        </div>
        
        <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
        
        <button type="submit" class="btn btn-warning" style="color:#fff;"><i class="fas fa-check-circle"></i> Perbarui Data</button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
