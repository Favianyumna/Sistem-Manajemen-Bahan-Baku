<?php
session_start(); // Memulai sesi
session_destroy(); // Menghancurkan sesi
header("Location: login.php"); // Arahkan kembali ke halaman login
exit(); // Pastikan tidak ada kode lain yang dieksekusi setelah ini
?>
