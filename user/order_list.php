<?php
session_start();
require_once '../config.php'; // Koneksi ke database
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pesanan dari database
$query = "SELECT o.*, p.name AS product_name FROM orders o 
          JOIN products p ON o.product_id = p.id 
          WHERE o.user_id = :user_id"; // Hanya ambil pesanan untuk pengguna ini
$stmt = $pdo->prepare($query);
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>List Pesanan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .order {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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
        <h1>List Pesanan</h1>
        <?php if (count($orders) > 0): ?>
            <?php foreach ($orders as $order): ?>
                <div class="order">
                    <h2>Produk: <?php echo htmlspecialchars($order['product_name']); ?></h2>
                    <p>Jumlah: <?php echo htmlspecialchars($order['quantity']); ?></p>
                    <p>Tanggal Pesan: <?php echo htmlspecialchars($order['created_at']); ?></p>
                    <p>Kode Pelacakan: <?php echo htmlspecialchars($order['tracking_code']); ?></p>
                    <form action="confirm_purchase.php" method="post">
                        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                        <button type="submit" class="btn btn-primary">Beli</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada pesanan yang ditemukan.</p>
        <?php endif; ?>
        <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
    </div>
</body>
</html>
