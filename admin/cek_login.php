<?php
// Cek session, jika belum ada session start, maka mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login sebagai admin
// Jika status bukan 'login_berhasil', kembalikan ke halaman login (index.php)
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login_berhasil") {
    header("location:index.php?pesan=belum_login");
    exit();
}
?>