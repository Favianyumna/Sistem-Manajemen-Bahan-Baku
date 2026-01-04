<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Link Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"> <!-- Menggunakan font Roboto -->
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }
        .header {
            background-color: #0056b3; /* Warna header */
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            margin: 0;
        }
        .header a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            transition: color 0.3s;
        }
        .header a:hover {
            color: #e0e0e0; /* Warna saat hover */
        }
        .dashboard-container {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            margin: 20px auto; /* Pusatkan kontainer */
            background-color: white;
        }
        .dashboard-container h1 {
            margin-bottom: 20px;
            color: #007bff;
        }
        .dashboard-container a {
            display: block;
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-decoration: none;
            color: #007bff;
            transition: background-color 0.3s, transform 0.3s; /* Transisi halus */
        }
        .dashboard-container a:hover {
            background-color: #007bff;
            color: white;
            transform: scale(1.05); /* Efek zoom saat hover */
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Admin</h1>
        <div>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    <div class="dashboard-container">
        <a href="upload.php"><i class="fas fa-upload"></i> Upload Barang</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Kelola Pengguna</a>
        <a href="products.php"><i class="fas fa-trash"></i> Hapus Barang</a>
        <a href="track_orders.php"><i class="fas fa-truck"></i> Pelacakan Pesanan</a>
    </div>
</body>
</html>
