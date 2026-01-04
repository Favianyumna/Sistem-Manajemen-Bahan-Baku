<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil data produk dari database
$query = "SELECT * FROM products"; // Ambil semua produk
$stmt = $pdo->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .product {
            background-color: white;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex; /* Menggunakan flexbox untuk menampilkan gambar dan informasi berdampingan */
            align-items: center; /* Menyelaraskan item secara vertikal */
        }
        .product img {
            max-width: 150px; /* Mengatur lebar maksimum gambar */
            margin-right: 20px; /* Jarak antara gambar dan informasi produk */
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Daftar Produk</h1>
        <?php foreach ($products as $product): ?>
            <div class="product">
                <img src="../<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div>
                    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                    <p>Harga: <?php echo htmlspecialchars($product['price']); ?></p>
                    <p>Deskripsi: <?php echo htmlspecialchars($product['description']); ?></p>
                    <p>Status: <?php echo htmlspecialchars($product['status']) ? 'Tersedia' : 'Tidak Tersedia'; ?></p>
                    <form action="order_process.php" method="post">
                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                        <input type="number" name="quantity" value="1" min="1" required>
                        <button type="submit" class="btn btn-primary">Pesan</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        <a href="dashboard.php" class="back-link">Kembali ke Beranda</a>
    </div>
</body>
</html>