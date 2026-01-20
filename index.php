<?php
// index.php - ROUTER UTAMA
// File ini yang mengatur halaman mana yang harus tampil

// 1. Wajib: Mulai Sesi untuk membaca status login
session_start();

// 2. Logika Pengecekan
if (isset($_SESSION['user_login']) && $_SESSION['user_login'] === true) {
    
    // SKENARIO A: SUDAH LOGIN
    // Panggil file Dashboard dari folder views
    require_once 'views/pages/dashboard.php';

} else {
    
    // SKENARIO B: BELUM LOGIN (atau baru logout)
    // Panggil file Login dari folder views
    require_once 'views/pages/login.php';
    
}
?>