<?php
// modules/opname/index.php
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';

// Pastikan hanya Manajer yang bisa mengakses halaman ini
// (Sudah ter-cover oleh auth_check.php secara global)

// Menangani form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang = $_POST['id_barang'] ?? '';
    $stok_fisik = $_POST['stok_fisik'] ?? '';
    $alasan = trim($_POST['alasan'] ?? '');
    $id_user = $_SESSION['user_id'];

    if (empty($id_barang) || $stok_fisik === '' || empty($alasan)) {
        $_SESSION['error'] = "Semua field harus diisi!";
    } else {
        try {
            $pdo->beginTransaction();

            // Ambil info barang saat ini
            $stmtCek = $pdo->prepare("SELECT nama_barang, stok, satuan_pakai FROM barang WHERE id = ?");
            $stmtCek->execute([$id_barang]);
            $barang = $stmtCek->fetch();

            if (!$barang) {
                $pdo->rollBack();
                $_SESSION['error'] = "Data barang tidak ditemukan!";
            } else {
                $stok_sistem = (int)$barang['stok'];
                $stok_fisik = (int)$stok_fisik;
                $selisih = $stok_fisik - $stok_sistem;
                $satuan = $barang['satuan_pakai'] ?: 'Unit';

                if ($selisih === 0) {
                    $pdo->rollBack();
                    $_SESSION['error'] = "Stok fisik sama dengan stok sistem. Tidak ada perubahan yang dilakukan.";
                } else {
                    // Update stok barang ke nilai fisik terbaru
                    $updateStok = $pdo->prepare("UPDATE barang SET stok = ? WHERE id = ?");
                    $updateStok->execute([$stok_fisik, $id_barang]);

                    // Format log aktivitas
                    $tanda = $selisih > 0 ? "+" : "";
                    $detailLog = "Penyesuaian stok {$barang['nama_barang']} dari {$stok_sistem} menjadi {$stok_fisik} (Selisih {$tanda}{$selisih} {$satuan}). Alasan: {$alasan}";
                    
                    $logStmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aksi, detail_perubahan) VALUES (?, ?, ?)");
                    $logStmt->execute([$id_user, 'Stock Opname', $detailLog]);

                    $pdo->commit();
                    $_SESSION['success'] = "Penyesuaian stok berhasil disimpan!";
                    
                    // Refresh halaman untuk menghindari form resubmission
                    echo "<script>window.location.href='index.php';</script>";
                    exit;
                }
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}

// Mengambil daftar barang untuk dropdown
try {
    $stmtBarang = $pdo->query("SELECT id, kode_barang, nama_barang, stok, satuan_pakai FROM barang WHERE status_aktif = 1 ORDER BY nama_barang ASC");
    $listBarang = $stmtBarang->fetchAll();
    
    // Ambil riwayat penyesuaian terbaru dari log_aktivitas
    $stmtLog = $pdo->query("SELECT l.*, u.nama_lengkap FROM log_aktivitas l JOIN users u ON l.id_user = u.id WHERE l.aksi = 'Stock Opname' ORDER BY l.id DESC LIMIT 10");
    $riwayatOpname = $stmtLog->fetchAll();
} catch (PDOException $e) {
    $listBarang = [];
    $riwayatOpname = [];
}
?>

<div class="page-header">
    <h2><i class="fas fa-sliders-h" style="color: var(--primary); margin-right: 10px;"></i> Penyesuaian Stok (Stock Opname)</h2>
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

<div class="dashboard-layout" style="margin-top:0;">
    <!-- Form Opname -->
    <div class="card" style="align-self: start;">
        <h3 style="margin-bottom: 20px; font-size: 1.2rem; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Form Opname Aktual</h3>
        
        <form method="POST" action="" id="formOpname">
            <div class="form-group">
                <label>Pilih Barang <span class="text-danger">*</span></label>
                <select name="id_barang" id="id_barang" class="form-control" required onchange="updateStokSistem()">
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach($listBarang as $b): ?>
                        <option value="<?php echo $b['id']; ?>" data-stok="<?php echo $b['stok']; ?>" data-satuan="<?php echo htmlspecialchars($b['satuan_pakai'] ?? ''); ?>">
                            <?php echo htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Stok Sistem Saat Ini</label>
                <div style="padding: 10px 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-weight: bold; color: #64748b;">
                    <span id="stok_sistem_display">-</span> <small id="satuan_display"></small>
                </div>
            </div>
            
            <div class="form-group">
                <label>Stok Fisik Aktual <span class="text-danger">*</span></label>
                <input type="number" name="stok_fisik" id="stok_fisik" class="form-control" placeholder="Contoh: 80" required min="0">
                <small class="text-muted" style="margin-top: 5px; display: block;">Masukkan jumlah fisik nyata yang ada di gudang.</small>
            </div>
            
            <div class="form-group">
                <label>Alasan Penyesuaian <span class="text-danger">*</span></label>
                <textarea name="alasan" class="form-control" rows="3" placeholder="Contoh: Tumpah, kedaluwarsa, selisih perhitungan, dll" required></textarea>
            </div>
            
            <hr style="border:0; border-top: 1px solid var(--border); margin: 25px 0;">
            
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;"><i class="fas fa-save"></i> Simpan Penyesuaian</button>
        </form>
    </div>

    <!-- Riwayat Opname Terakhir -->
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 1.2rem; border-bottom: 1px solid var(--border); padding-bottom: 10px;">Riwayat Penyesuaian Terakhir</h3>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Petugas</th>
                        <th>Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($riwayatOpname) > 0): ?>
                        <?php foreach($riwayatOpname as $log): ?>
                        <tr>
                            <td style="font-size: 0.85rem; color: var(--text-muted); min-width: 110px;"><?php echo date('d M Y H:i', strtotime($log['created_at'])); ?></td>
                            <td><strong><?php echo htmlspecialchars($log['nama_lengkap']); ?></strong></td>
                            <td style="white-space: normal; min-width: 250px; font-size: 0.9rem;">
                                <?php echo htmlspecialchars($log['detail_perubahan']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center" style="padding: 30px; color: var(--text-muted);">
                                Belum ada riwayat stock opname.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function updateStokSistem() {
    const select = document.getElementById('id_barang');
    const display = document.getElementById('stok_sistem_display');
    const satuanDisplay = document.getElementById('satuan_display');
    
    if (select.selectedIndex > 0) {
        const option = select.options[select.selectedIndex];
        display.textContent = option.getAttribute('data-stok');
        satuanDisplay.textContent = option.getAttribute('data-satuan');
    } else {
        display.textContent = '-';
        satuanDisplay.textContent = '';
    }
}
</script>

<?php require_once '../../includes/footer.php'; ?>
