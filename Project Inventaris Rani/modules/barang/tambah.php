<?php
// modules/barang/tambah.php
require_once '../../includes/auth_check.php';

$error = '';
// Memproses inputan saat user men-submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_barang']);
    $nama = trim($_POST['nama_barang']);
    $id_kategori = trim($_POST['id_kategori']);
    $kondisi = trim($_POST['kondisi']);
    $stok = trim($_POST['stok']);

    // Validasi Sisi Server (PHP) - Lapis keamanan kedua
    if ($kode === '' || $nama === '' || $id_kategori === '' || $kondisi === '' || $stok === '') {
        $error = "Semua kolom form wajib diisi!";
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = "Nilai stok harus berupa angka dan tidak boleh negatif!";
    } else {
        try {
            $cek = $pdo->prepare("SELECT id FROM barang WHERE kode_barang = ?");
            $cek->execute([$kode]);
            if ($cek->rowCount() > 0) {
                $error = "Kode barang ($kode) sudah terdaftar, silakan gunakan kode yang lain.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO barang (kode_barang, nama_barang, id_kategori, kondisi, stok) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$kode, $nama, $id_kategori, $kondisi, $stok]);
                
                $_SESSION['success'] = "Data barang berhasil ditambahkan ke sistem!";
                header("Location: index.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem saat menyimpan data: " . $e->getMessage();
        }
    }
}

try {
    $kategoriList = $pdo->query("SELECT * FROM kategori")->fetchAll();
} catch (PDOException $e) {
    $kategoriList = [];
}

require_once '../../includes/header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-plus-circle" style="color: var(--primary); margin-right: 10px;"></i> Tambah Barang Baru</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Menambahkan id="formBarang" agar tertaut dengan validasi JS -->
    <form id="formBarang" method="POST" action="">
        <div class="form-group">
            <label>Kode Barang <span class="text-danger">*</span></label>
            <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: KOMP-001" value="<?php echo htmlspecialchars($_POST['kode_barang'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Nama / Merk Barang <span class="text-danger">*</span></label>
            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: PC Dell Optiplex 3080" value="<?php echo htmlspecialchars($_POST['nama_barang'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Kategori <span class="text-danger">*</span></label>
            <select name="id_kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach($kategoriList as $k): ?>
                    <?php $selected = (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $k['id']) ? 'selected' : ''; ?>
                    <option value="<?php echo $k['id']; ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if(count($kategoriList) == 0): ?>
                <small class="text-danger mt-1" style="display:block; margin-top: 5px;"><i class="fas fa-info-circle"></i> Perhatian: Belum ada data kategori. Anda harus menambah kategori terlebih dahulu di database.</small>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label>Kondisi <span class="text-danger">*</span></label>
            <select name="kondisi" class="form-control" required>
                <?php $kond_val = $_POST['kondisi'] ?? ''; ?>
                <option value="Baik" <?php echo ($kond_val == 'Baik') ? 'selected' : ''; ?>>Baik (Dapat Digunakan)</option>
                <option value="Rusak" <?php echo ($kond_val == 'Rusak') ? 'selected' : ''; ?>>Rusak (Perlu Perbaikan/Afkir)</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Jumlah Stok <span class="text-danger">*</span></label>
            <!-- Menambahkan id="stok" agar divalidasi tidak boleh minus oleh JS -->
            <input type="number" id="stok" name="stok" class="form-control" min="0" value="<?php echo htmlspecialchars($_POST['stok'] ?? '0'); ?>" required>
        </div>
        
        <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
        
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data Barang</button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
