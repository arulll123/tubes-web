<?php
// modules/barang_masuk/tambah.php
require_once '../../includes/auth_check.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang = $_POST['id_barang'];
    $id_supplier = $_POST['id_supplier'];
    $jumlah = $_POST['jumlah'];
    $tgl_kedaluwarsa = !empty($_POST['tgl_kedaluwarsa']) ? $_POST['tgl_kedaluwarsa'] : null;
    $keterangan = trim($_POST['keterangan']);
    $id_user = $_SESSION['user_id'];

    if (empty($id_barang) || empty($id_supplier) || empty($jumlah)) {
        $error = "Pilih barang, supplier, dan masukkan jumlah!";
    } elseif (!is_numeric($jumlah) || $jumlah <= 0) {
        $error = "Jumlah harus berupa angka lebih dari 0!";
    } else {
        try {
            // Gunakan Transaction agar jika salah satu gagal, semuanya batal (Data Consistency)
            $pdo->beginTransaction();

            // 1. Cek info barang untuk rasio konversi
            $cekBarang = $pdo->prepare("SELECT nama_barang, satuan_beli, satuan_pakai, rasio_konversi FROM barang WHERE id = ?");
            $cekBarang->execute([$id_barang]);
            $barang = $cekBarang->fetch();

            if (!$barang) {
                $error = "Data barang tidak ditemukan!";
                $pdo->rollBack();
            } else {
                // 2. Kalkulasi Rasio Konversi (Misal 1 Pack = 50 Pcs)
                $rasio = ($barang['rasio_konversi'] > 0) ? $barang['rasio_konversi'] : 1;
                $stokBertambah = $jumlah * $rasio;

                // 3. Simpan riwayat masuk (mencatat jumlah aslinya di nota supplier)
                $stmt = $pdo->prepare("INSERT INTO barang_masuk (id_barang, id_supplier, id_user, jumlah, tgl_kedaluwarsa, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id_barang, $id_supplier, $id_user, $jumlah, $tgl_kedaluwarsa, $keterangan]);

                // 4. Tambah stok barang berdasarkan hasil konversi yang sudah dikali rasio
                $updateStok = $pdo->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
                $updateStok->execute([$stokBertambah, $id_barang]);

                // 5. Catat ke log_aktivitas
                $sat_beli = htmlspecialchars($barang['satuan_beli'] ?: 'Unit');
                $sat_pakai = htmlspecialchars($barang['satuan_pakai'] ?: 'Unit');
                $detailLog = "Restock: Menerima {$barang['nama_barang']} sebanyak {$jumlah} {$sat_beli} (Stok inventaris bertambah {$stokBertambah} {$sat_pakai})";
                
                $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi, detail_perubahan) VALUES (?, ?, ?)");
                $logStmt->execute([$id_user, 'Barang Masuk', $detailLog]);

                // Konfirmasi operasi database sukses
                $pdo->commit();
                
                $_SESSION['success'] = "Barang masuk berhasil dicatat. Stok bertambah {$stokBertambah} {$sat_pakai}!";
                header("Location: index.php");
                exit;
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}

// Ambil data untuk opsi dropdown
$barangList = $pdo->query("SELECT id, kode_barang, nama_barang, stok FROM barang ORDER BY nama_barang ASC")->fetchAll();
$supplierList = $pdo->query("SELECT id, nama_supplier FROM supplier ORDER BY nama_supplier ASC")->fetchAll();

require_once '../../includes/header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-plus-circle" style="color: var(--success); margin-right: 10px;"></i> Form Barang Masuk</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form id="formBarang" method="POST" action="">
        <div class="form-group">
            <label>Pilih Barang <span class="text-danger">*</span></label>
            <select name="id_barang" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach($barangList as $b): ?>
                    <option value="<?php echo $b['id']; ?>">
                        [<?php echo htmlspecialchars($b['kode_barang']); ?>] <?php echo htmlspecialchars($b['nama_barang']); ?> (Stok saat ini: <?php echo $b['stok']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Pilih Supplier <span class="text-danger">*</span></label>
            <select name="id_supplier" class="form-control" required>
                <option value="">-- Pilih Supplier --</option>
                <?php foreach($supplierList as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nama_supplier']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Jumlah Masuk (Qty) <span class="text-danger">*</span></label>
            <input type="number" id="stok" name="jumlah" class="form-control" min="1" required>
        </div>
        
        <div class="form-group">
            <label>Tanggal Kedaluwarsa (Expired Date)</label>
            <input type="date" name="tgl_kedaluwarsa" class="form-control">
            <small class="text-muted" style="margin-top: 5px; display: block;">Kosongkan jika bahan baku tidak memiliki masa kedaluwarsa.</small>
        </div>
        
        <div class="form-group">
            <label>Keterangan Tambahan (Opsional)</label>
            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Pengadaan biji kopi tambahan bulan ini">
        </div>
        
        <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
        <button type="submit" class="btn btn-primary" style="background: var(--success);"><i class="fas fa-check"></i> Proses Barang Masuk</button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
