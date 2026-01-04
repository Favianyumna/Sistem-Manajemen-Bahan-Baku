<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Cek apakah username sudah ada
    $query = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['username' => $username]);

    if ($stmt->rowCount() > 0) {
        echo "Username sudah terdaftar.";
    } else {
        // Simpan pengguna baru ke database
        $query = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['username' => $username, 'password' => $password]);
        
        // Redirect ke halaman login setelah registrasi berhasil
        header("Location: login.php");
        exit();
    }
} else {
    echo "Metode tidak diizinkan.";
}
?>
