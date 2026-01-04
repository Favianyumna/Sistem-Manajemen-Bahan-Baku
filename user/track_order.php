<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

$status = '';
if (isset($_GET['tracking_code'])) {
    $tracking_code = $_GET['tracking_code'];

    // Ambil data pesanan berdasarkan kode pelacakan
    $query = "SELECT o.*, p.name AS product_name, p.image AS product_image, u.username FROM orders o 
              JOIN products p ON o.product_id = p.id 
              JOIN users u ON o.user_id = u.id 
              WHERE o.tracking_code = :tracking_code";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['tracking_code' => $tracking_code]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        $status = htmlspecialchars($order['shipping_status']);
    } else {
        $error_message = "Kode pelacakan tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lacak Pesanan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .tracking-container {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin: 50px auto;
            max-width: 600px;
        }
        .tracking-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .tracking-info {
            margin-top: 20px;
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
        <div class="tracking-container">
            <h1 class="tracking-header">Lacak Pesanan</h1>
            <form action="track_order.php" method="get" class="mb-4">
                <div class="input-group">
                    <input type="text" name="tracking_code" class="form-control" placeholder="Masukkan Kode Pelacakan" required>
                    <button type="submit" class="btn btn-primary">Lacak</button>
                </div>
            </form>
            <?php if (isset($order)): ?>
                <div class="tracking-info">
                    <h2>Detail Pesanan</h2>
                    <p><strong>Produk:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>
                    <img src="../<?php echo htmlspecialchars($order['product_image']); ?>" alt="<?php echo htmlspecialchars($order['product_name']); ?>" class="img-fluid" style="max-width: 200px;">
                    <p><strong>Nama Pembeli:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
                    <p><strong>Status:</strong> <?php echo $status; ?></p>
                </div>
            <?php elseif (isset($error_message)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
