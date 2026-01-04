<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // Hapus entri terkait di tabel orders
    $deleteOrdersQuery = "DELETE FROM orders WHERE user_id = :user_id";
    $deleteOrdersStmt = $pdo->prepare($deleteOrdersQuery);
    $deleteOrdersStmt->execute(['user_id' => $user_id]);

    // Hapus pengguna dari database
    $query = "DELETE FROM users WHERE id = :user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['user_id' => $user_id]);

    header("Location: manage_users.php"); // Redirect kembali ke halaman kelola pengguna
    exit();
}
