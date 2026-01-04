<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Link Font Awesome -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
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
            transition: background-color 0.3s;
        }
        .dashboard-container a:hover {
            background-color: #007bff;
            color: white;
        }
        .search-container {
            margin-bottom: 20px;
        }
        .search-container input[type="text"] {
            padding: 10px;
            width: 80%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-container button {
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .search-container button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard User</h1>
        <div>
            <a href="user_profile.php"><i class="fas fa-user-circle"></i> Profil Pengguna</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    <div class="dashboard-container">
        <div class="search-container">
            <input type="text" placeholder="Cari pesanan..." id="searchOrder">
            <button onclick="searchOrder()">Cari</button>
        </div>
        <a href="order_list.php"><i class="fas fa-list"></i> List Pesanan</a>
        <a href="track_order.php"><i class="fas fa-truck"></i> Lacak Pesanan</a>
        <a href="view_products.php"><i class="fas fa-box"></i> Lihat Produk</a>
    </div>

    <script>
        function searchOrder() {
            const query = document.getElementById('searchOrder').value;
            // Implementasikan logika pencarian di sini
            alert('Mencari pesanan: ' + query);
        }
    </script>
</body>
</html>
