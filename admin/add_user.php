<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Periksa apakah username sudah ada
    $checkQuery = "SELECT COUNT(*) FROM users WHERE username = :username";
    $checkStmt = $pdo->prepare($checkQuery);
    $checkStmt->execute(['username' => $username]);
    $userExists = $checkStmt->fetchColumn();

    if ($userExists) {
        echo "Username sudah terdaftar. Silakan pilih username lain.";
    } else {
        // Simpan pengguna baru ke database
        $query = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['username' => $username, 'password' => $password]);

        header("Location: manage_users.php"); // Redirect kembali ke halaman kelola pengguna
        exit();
    }
}
?>
