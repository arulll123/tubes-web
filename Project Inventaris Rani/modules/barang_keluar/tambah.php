<?php
// modules/barang_keluar/tambah.php
require_once '../../includes/auth_check.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang = $_POST['id_barang'];
    $nama_tujuan = trim($_POST['nama_tujuan']);
    $jumlah = $_POST['jumlah'];
    $keterangan = trim($_POST['keterangan']);
    $id_user = $_SESSION['user_id'];

    if (empty($id_barang) || empty($nama_tujuan) || empty($jumlah)) {
        $error = "Pilih barang, masukkan nama tujuan/peminjam, dan jumlah!";
    } elseif (!is_numeric($jumlah) || $jumlah <= 0) {
        $error = "Jumlah harus berupa angka lebih dari 0!";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Ambil data barang untuk nama dan error handling
            $cekStok = $pdo->prepare("SELECT stok, nama_barang FROM barang WHERE id = ?");
            $cekStok->execute([$id_barang]);
            $barang = $cekStok->fetch();

            if (!$barang) {
                $error = "Data barang tidak ditemukan!";
                $pdo->rollBack();
            } else {
                // 2. Atomic Update (Mencegah Race Condition)
                // Mengurangi stok HANYA jika sisa stok di database >= jumlah yang diminta
                $updateStok = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE id = ? AND stok >= ?");
                $updateStok->execute([$jumlah, $id_barang, $jumlah]);

                // rowCount() akan mereturn 0 jika query gagal (stok tidak mencukupi saat query tereksekusi)
                if ($updateStok->rowCount() === 0) {
                    $error = "Gagal! Stok barang <strong>" . htmlspecialchars($barang['nama_barang']) . "</strong> saat ini tidak mencukupi atau terjadi transaksi bersamaan.";
                    $pdo->rollBack();
                } else {
                    // 3. Simpan riwayat keluar
                    $stmt = $pdo->prepare("INSERT INTO barang_keluar (id_barang, id_user, nama_tujuan, jumlah, keterangan) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$id_barang, $id_user, $nama_tujuan, $jumlah, $keterangan]);

                    // 4. Catat ke log_aktivitas
                    $detailLog = "Distribusi: Mengeluarkan {$barang['nama_barang']} sebanyak {$jumlah} unit ke {$nama_tujuan}";
                    $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi, detail_perubahan) VALUES (?, ?, ?)");
                    $logStmt->execute([$id_user, 'Barang Keluar', $detailLog]);

                    $pdo->commit();
                    
                    $_SESSION['success'] = "Barang keluar berhasil diproses dan aktivitas dicatat di Log!";
                    header("Location: index.php");
                    exit;
                }
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}

// Hanya tampilkan barang yang stoknya lebih dari 0
$barangList = $pdo->query("SELECT id, kode_barang, nama_barang, stok FROM barang WHERE stok > 0 ORDER BY nama_barang ASC")->fetchAll();

require_once '../../includes/header.php';
?>

<div class="page-header">
    <h2><i class="fas fa-arrow-circle-up" style="color: var(--warning); margin-right: 10px;"></i> Form Barang Keluar</h2>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div> <!-- Tanpa htmlspecialchars agar tag <strong> berjalan -->
    <?php endif; ?>

    <form id="formBarang" method="POST" action="">
        <div class="form-group">
            <label>Pilih Barang <span class="text-danger">*</span></label>
            <select name="id_barang" class="form-control" required>
                <option value="">-- Pilih Barang (Yang Ada Stok) --</option>
                <?php foreach($barangList as $b): ?>
                    <option value="<?php echo $b['id']; ?>">
                        [<?php echo htmlspecialchars($b['kode_barang']); ?>] <?php echo htmlspecialchars($b['nama_barang']); ?> (Stok: <?php echo $b['stok']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Nama Tujuan / Peminjam <span class="text-danger">*</span></label>
            <input type="text" name="nama_tujuan" class="form-control" placeholder="Contoh: Barista Shift Pagi, atau Keperluan Dapur" value="<?php echo htmlspecialchars($_POST['nama_tujuan'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Jumlah Keluar (Qty) <span class="text-danger">*</span></label>
            <input type="number" id="stok" name="jumlah" class="form-control" min="1" required>
        </div>
        
        <div class="form-group">
            <label>Keterangan Tambahan (Opsional)</label>
            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Dipinjam untuk event, atau Barang Rusak (Afkir)">
        </div>
        
        <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
        <button type="submit" class="btn btn-warning" style="color:#fff;"><i class="fas fa-check"></i> Proses Barang Keluar</button>
    </form>
</div>

<?php require_once '../../includes/footer.php'; ?>
