<?php
// login.php

// Memulai session, wajib dipanggil di baris paling atas sebelum ada output HTML
session_start();

// Memanggil file koneksi database
require_once 'config/config.php';

// Jika user sudah memiliki session (sudah login), langsung arahkan ke Dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: modules/dashboard/index.php");
    exit;
}

$error = '';
// Mengecek apakah Cookie 'remember_user' ada. Jika ada, simpan ke variabel untuk ditampilkan di input username
$saved_username = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : '';

// Mengeksekusi blok ini hanya saat form disubmit (metode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil dan membersihkan inputan
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    $remember = isset($_POST['remember']); // Akan true jika checkbox dicentang

    // Validasi input sisi server (Server-side validation)
    if (empty($user) || empty($pass)) {
        $error = "Username dan Password tidak boleh kosong!";
    } else {
        try {
            // Menggunakan Prepared Statement PDO untuk mencegah celah keamanan SQL Injection
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $user]);
            $userData = $stmt->fetch();

            // Jika username ditemukan di database
            if ($userData) {
                // Verifikasi password menggunakan algoritma hashing standar (BCRYPT)
                if (password_verify($pass, $userData['password'])) {
                    
                    // 1. Set Session PHP untuk menandai bahwa user sudah berhasil login
                    $_SESSION['user_id'] = $userData['id'];
                    $_SESSION['username'] = $userData['username'];
                    $_SESSION['role'] = $userData['role'];
                    $_SESSION['nama_lengkap'] = $userData['nama_lengkap'];

                    // 2. Set Cookie untuk fitur "Remember Me" jika dicentang
                    if ($remember) {
                        // Masa berlaku cookie: 7 hari (7 * 24 jam * 60 menit * 60 detik)
                        setcookie('remember_user', $user, time() + (7 * 24 * 60 * 60), "/");
                    } else {
                        // Opsional: Hapus cookie jika checkbox tidak dicentang (set masa berlaku ke waktu lampau)
                        setcookie('remember_user', '', time() - 3600, "/");
                    }

                    // Arahkan ke halaman dashboard
                    header("Location: modules/dashboard/index.php");
                    exit;
                } else {
                    $error = "Password yang Anda masukkan salah!";
                }
            } else {
                $error = "Username tidak terdaftar!";
            }
        } catch (PDOException $e) {
            // Menangkap error database pada saat query
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventaris Kedai Kopi</title>
    <style>
        /* Tampilan UI yang bersih, modern dan responsif menggunakan Vanilla CSS */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-card { background: #ffffff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); width: 100%; max-width: 400px; }
        .login-card h2 { text-align: center; margin-bottom: 25px; color: #2c3e50; font-weight: 600; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #34495e; font-size: 14px; font-weight: 500; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #dcdde1; border-radius: 6px; font-size: 15px; transition: border-color 0.3s; }
        .form-control:focus { outline: none; border-color: #8b5a2b; box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.2); }
        .btn-login { width: 100%; padding: 12px; background-color: #8b5a2b; color: #fff; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .btn-login:hover { background-color: #6e441d; }
        .alert-error { background-color: #ffeaa7; color: #d63031; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; border-left: 4px solid #d63031; }
        .checkbox-group { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 14px; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login Inventaris</h2>
    
    <!-- Tampilkan pesan error jika ada -->
    <?php if (!empty($error)): ?>
        <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <!-- Value akan terisi otomatis jika ada cookie remember_user -->
            <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($saved_username); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        
        <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember" <?php echo !empty($saved_username) ? 'checked' : ''; ?>>
            <label for="remember">Ingat username saya (7 Hari)</label>
        </div>
        
        <button type="submit" class="btn-login">Masuk ke Sistem</button>
    </form>
</div>

</body>
</html>
