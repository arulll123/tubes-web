:root {
    --primary: #8b5a2b; /* Warna Kopi Susu / Coklat */
    --primary-hover: #6e441d; /* Coklat tua */
    --secondary: #8d7b68;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --dark: #3e2723; /* Cokelat tua untuk sidebar */
    --darker: #261612; /* Cokelat sangat gelap */
    --light: #f5f0e6; /* Krem hangat untuk background */
    --white: #ffffff;
    --border: #e6dace; /* Border krem gelap */
    --text-main: #4a3b32; /* Teks warna kopi */
    --text-muted: #8c7b70;
    --sidebar-width: 250px;
}

* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
body { background-color: var(--light); color: var(--text-main); line-height: 1.6; }
a { text-decoration: none; }

/* Animasi Fade-In Halus */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Layout Utama */
.dashboard-container { display: flex; min-height: 100vh; overflow-x: hidden; }

/* Sidebar (Menu Samping) */
.sidebar { 
    width: var(--sidebar-width); 
    background: linear-gradient(180deg, var(--darker) 0%, var(--dark) 100%); 
    color: var(--white); 
    display: flex; 
    flex-direction: column; 
    position: fixed; 
    height: 100vh; 
    z-index: 100;
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1); /* Efek slide yang lebih mulus */
}
.sidebar-header { 
    padding: 25px 20px; 
    border-bottom: 1px solid rgba(255,255,255,0.05); 
    text-align: center; 
    font-size: 1.3rem; 
    font-weight: 700; 
    letter-spacing: 1px;
}
.sidebar-header i { color: var(--primary); margin-right: 8px; }
.sidebar-menu { list-style: none; padding: 20px 0; }
.sidebar-menu li a { 
    display: flex; align-items: center;
    padding: 15px 25px; 
    color: rgba(255,255,255,0.6); 
    font-weight: 500; 
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); 
}
.sidebar-menu li a:hover { 
    background: rgba(255,255,255,0.05); 
    color: var(--white); 
    border-left: 5px solid var(--primary);
    padding-left: 28px; /* Animasi geser ke kanan saat dihover */
}
.sidebar-menu li a i { width: 25px; font-size: 1.1rem; }

/* Area Konten Utama */
.main-content { 
    flex: 1; 
    margin-left: var(--sidebar-width); 
    display: flex; 
    flex-direction: column; 
    transition: margin-left 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Navigasi Atas */
.topbar { 
    background: rgba(255, 255, 255, 0.95); 
    backdrop-filter: blur(8px); /* Efek kaca halus */
    padding: 15px 30px; 
    box-shadow: 0 4px 20px rgba(0,0,0,0.02); 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    position: sticky;
    top: 0;
    z-index: 99;
}
.menu-toggle { display: none; background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-main); }
.content-wrapper { 
    padding: 30px; 
    animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; /* Halaman muncul dengan fade-in */
}
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.page-header h2 { font-size: 1.5rem; color: var(--dark); font-weight: 700; }

/* Kartu / Container Putih */
.card { 
    background: var(--white); 
    border-radius: 16px; /* Radius lebih melengkung */
    padding: 30px; 
    box-shadow: 0 10px 30px rgba(62, 39, 35, 0.04); /* Shadow super lembut bernuansa kopi */
    border: 1px solid rgba(230, 218, 206, 0.4); 
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s;
}
.card:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 20px 40px rgba(62, 39, 35, 0.08); 
}
.card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }

/* Tabel */
.table-responsive { overflow-x: auto; border-radius: 8px; }
.table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 10px; white-space: nowrap; }
.table th, .table td { padding: 16px 20px; text-align: left; border-bottom: 1px solid var(--border); }
.table th { background: #faf8f5; font-weight: 600; color: var(--text-muted); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.8px; }
.table tr { transition: background 0.3s ease; }
.table tr:hover { background: #fdfbf9; /* Efek hover baris tabel super halus */ }
.table td { color: var(--text-main); }

/* Tombol */
.btn { 
    padding: 10px 20px; border-radius: 10px; border: none; cursor: pointer; font-size: 14px; font-weight: 600; 
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: inline-flex; align-items: center; gap: 8px; color: var(--white); 
}
.btn:hover { transform: translateY(-2px); }
.btn:active { transform: scale(0.96); }
.btn-primary { background: var(--primary); box-shadow: 0 4px 12px rgba(139, 90, 43, 0.2); }
.btn-primary:hover { background: var(--primary-hover); box-shadow: 0 8px 16px rgba(139, 90, 43, 0.3); }
.btn-secondary { background: var(--secondary); box-shadow: 0 4px 12px rgba(141, 123, 104, 0.15); }
.btn-secondary:hover { background: #7a6958; }
.btn-warning { background: var(--warning); color: #fff; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); }
.btn-warning:hover { background: #d97706; }
.btn-danger { background: var(--danger); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2); }
.btn-danger:hover { background: #dc2626; }
.btn-sm { padding: 7px 14px; font-size: 13px; border-radius: 8px; }

/* Form */
.form-group { margin-bottom: 22px; position: relative; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-main); font-size: 14px; }
.form-control { 
    width: 100%; padding: 14px 16px; border: 2px solid var(--border); border-radius: 10px; 
    outline: none; font-size: 15px; transition: all 0.3s ease; background: #fffcf9; color: var(--dark);
}
.form-control:focus { border-color: var(--primary); background: #ffffff; box-shadow: 0 0 0 4px rgba(139, 90, 43, 0.1); }

/* Validasi Form Sisi Klien */
.form-control.is-invalid { border-color: var(--danger); background: #fff5f5; }
.invalid-feedback { color: var(--danger); font-size: 12.5px; margin-top: 6px; display: block; font-weight: 600; animation: shake 0.4s; }
@keyframes shake { 0%, 100% {transform: translateX(0);} 25% {transform: translateX(-5px);} 75% {transform: translateX(5px);} }

/* Notifikasi / Alert */
.alert { padding: 16px 20px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; border-left: 6px solid transparent; display: flex; align-items: center; gap: 12px; font-weight: 500; animation: fadeIn 0.4s ease-out; }
.alert-danger { background: #fef2f2; color: #991b1b; border-color: #ef4444; }
.alert-success { background: #ecfdf5; color: #065f46; border-color: #10b981; }

/* Badge Label */
.badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.3px; }
.badge-success { background: #d1fae5; color: #065f46; }
.badge-danger { background: #fee2e2; color: #991b1b; }

/* Modal Khusus */
.modal-overlay {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(38, 22, 18, 0.4); backdrop-filter: blur(6px); /* Nuansa kopi gelap dengan blur */
    display: flex; justify-content: center; align-items: center;
    z-index: 1000; opacity: 0; visibility: hidden; transition: all 0.4s ease;
}
.modal-overlay.active { opacity: 1; visibility: visible; }
.modal-content {
    background: var(--white); padding: 35px 30px; border-radius: 20px; width: 90%; max-width: 420px;
    transform: translateY(-30px) scale(0.9); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); 
    text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.15); border: 1px solid rgba(0,0,0,0.05);
}
.modal-overlay.active .modal-content { transform: translateY(0) scale(1); }
.modal-icon { font-size: 50px; color: var(--danger); margin-bottom: 20px; }
.modal-content h3 { color: var(--dark); margin-bottom: 12px; font-size: 1.5rem; font-weight: 700; }
.modal-content p { color: var(--text-muted); margin-bottom: 30px; font-size: 15px; }
.modal-actions { display: flex; justify-content: center; gap: 15px; }

/* Responsivitas Mobile yang Diperhalus */
@media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.active { transform: translateX(0); box-shadow: 5px 0 25px rgba(0,0,0,0.1); }
    .main-content { margin-left: 0; }
    .menu-toggle { display: block; }
    
    .page-header { flex-direction: column; align-items: flex-start; gap: 15px; }
    .content-wrapper { padding: 15px; }
    .card { padding: 20px; border-radius: 12px; }
    .table th, .table td { padding: 12px 10px; font-size: 14px; }
    .topbar { padding: 15px 20px; }
    .btn { padding: 10px 16px; font-size: 13px; }
}
