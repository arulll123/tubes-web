<?php
// logout.php

// 1. Memulai session untuk mengambil data session aktif
session_start();

// 2. Mengosongkan semua variabel $_SESSION
session_unset();

// 3. Menghancurkan session secara permanen dari server
session_destroy();

// Catatan: Kita TIDAK menghapus cookie 'remember_user' di sini.
// Tujuannya agar saat user kembali ke halaman login, username-nya masih terisi otomatis (jika sebelumnya mencentang Ingat Saya).
// Jika Anda ingin logout juga menghapus cookie, buka komentar baris di bawah ini:
// setcookie('remember_user', '', time() - 3600, "/");

// 4. Mengarahkan kembali pengguna ke halaman login
header("Location: login.php");
exit;
?>
