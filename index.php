<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #0056b3;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .header h1 {
            margin: 0;
            display: flex;
            align-items: center;
        }
        .header img {
            height: 80px;
            margin-right: 15px;
            border-radius: 10px;
        }
        .header-right {
            display: flex;
            align-items: center;
        }
        .hamburger {
            margin-right: 20px;
            cursor: pointer;
            font-size: 24px;
        }
        .register-link {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        .register-link:hover {
            color: #e0e0e0;
        }
        .menu {
            display: none;
            flex-direction: column;
            gap: 10px;
        }
        .menu a {
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            background-color: #007bff;
            transition: background-color 0.3s, transform 0.3s;
        }
        .menu a:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .content {
            text-align: center;
            margin-top: 50px;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .product {
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        .product img {
            width: 100%;
            border-radius: 10px;
            max-height: 150px;
            object-fit: cover;
        }
        .product h3 {
            margin: 10px 0 5px;
            font-size: 1.2em;
        }
        .product p {
            margin: 5px 0;
        }
    </style>
    <script>
        function toggleMenu() {
            const menu = document.getElementById('menu');
            menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>
            <img src="assets/images/Ms.jpg" alt="SIMAPERBA"> 
            SIMAPERBA
        </h1>
        <div class="header-right">
            <div class="hamburger" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>
            <a href="user/register.php" class="register-link"><i class="fas fa-user-plus"></i> Daftar</a>
        </div>
    </div>
    <div class="menu" id="menu">
        <a href="user/login.php"><i class="fas fa-user"></i> Masuk User</a>
        <a href="admin/login.php"><i class="fas fa-user-shield"></i> Masuk Admin</a>
        <a href="user/track_order.php"><i class="fas fa-truck"></i> Lacak Pesanan</a>
    </div>
    <div class="content">
        <h2>Stok Bahan Baku</h2>
        <div class="products">
            <?php
            require_once 'config.php'; // Menghubungkan ke database

            // Ambil data produk dari database
            $query = "SELECT * FROM products"; // Ambil semua produk
            $stmt = $pdo->prepare($query);
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Tampilkan produk
            foreach ($products as $product) {
                echo '<div class="product">';
                echo '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
                echo '<p>Deskripsi: ' . (isset($product['description']) ? htmlspecialchars($product['description']) : 'Tidak ada deskripsi.') . '</p>';
                echo '<p>Status: ' . (htmlspecialchars($product['status']) ? 'Tersedia' : 'Tidak Tersedia') . '</p>';
                echo '<p>Harga: ' . htmlspecialchars($product['price']) . '</p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
