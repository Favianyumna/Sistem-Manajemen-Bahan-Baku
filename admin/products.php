<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['admin_logged_in'])) {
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
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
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
        <h1 class="text-center mb-4">Daftar Produk</h1>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="product-card p-4">
                        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                        <img src="../<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-fluid" style="max-height: 200px; object-fit: cover;">
                        <p>Harga: <?php echo htmlspecialchars($product['price']); ?></p>
                        <p>Deskripsi: <?php echo htmlspecialchars($product['description']); ?></p>
                        <p>Status: <?php echo htmlspecialchars($product['status']) ? 'Tersedia' : 'Tidak Tersedia'; ?></p>
                        <a href="delete_item.php?name=<?php echo urlencode(htmlspecialchars($product['name'])); ?>" class="btn btn-danger">Hapus</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
    </div>
</body>
</html>
