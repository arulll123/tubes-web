<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Kedai Kopi</title>
    <!-- Google Fonts: Inter untuk tampilan modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS kita -->
    <link rel="stylesheet" href="../../assets/css/style.css">
    <!-- FontAwesome untuk ikon modern -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Menu -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-coffee"></i> Coffee Shop</h2>
            </div>
            <?php $active_module = basename(dirname($_SERVER['PHP_SELF'])); ?>
            <ul class="sidebar-menu">
                <li><a href="../dashboard/index.php" class="<?php echo $active_module == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="../supplier/index.php" class="<?php echo $active_module == 'supplier' ? 'active' : ''; ?>"><i class="fas fa-truck"></i> Data Supplier</a></li>
                <li><a href="../barang/index.php" class="<?php echo $active_module == 'barang' ? 'active' : ''; ?>"><i class="fas fa-boxes"></i> Data Barang</a></li>
                <li><a href="../barang_masuk/index.php" class="<?php echo $active_module == 'barang_masuk' ? 'active' : ''; ?>"><i class="fas fa-arrow-circle-down" style="color: var(--success);"></i> Barang Masuk</a></li>
                <li><a href="../barang_keluar/index.php" class="<?php echo $active_module == 'barang_keluar' ? 'active' : ''; ?>"><i class="fas fa-arrow-circle-up" style="color: var(--warning);"></i> Barang Keluar</a></li>
                <li><a href="../opname/index.php" class="<?php echo $active_module == 'opname' ? 'active' : ''; ?>"><i class="fas fa-sliders-h" style="color: #a855f7;"></i> Penyesuaian Stok</a></li>
                <li><a href="../laporan/index.php" class="<?php echo $active_module == 'laporan' ? 'active' : ''; ?>"><i class="fas fa-file-invoice" style="color: #60a5fa;"></i> Laporan Inventaris</a></li>
                <li><a href="../../logout.php" class="text-danger" style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.05);"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>
        
        <style>
            /* Active State Sidebar CSS */
            .sidebar-menu li a.active {
                background: rgba(255,255,255,0.08); 
                color: var(--white); 
                border-left: 5px solid var(--primary);
                padding-left: 28px;
            }
        </style>
        
        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Topbar (Header Atas) -->
            <header class="topbar">
                <!-- Tombol menu hamburger untuk tampilan HP -->
                <button id="menuToggle" class="menu-toggle"><i class="fas fa-bars"></i></button>
                
                <div class="user-info">
                    <span style="font-weight: 600; color: #334155;">
                        <i class="fas fa-user-circle" style="color: var(--primary); font-size: 1.2rem; margin-right: 5px;"></i> 
                        Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Administrator'); ?>
                    </span>
                </div>
            </header>
            
            <!-- Wrapper untuk konten tiap halaman -->
            <div class="content-wrapper">
