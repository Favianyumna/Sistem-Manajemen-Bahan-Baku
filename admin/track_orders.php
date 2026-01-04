<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil semua pesanan dari database yang belum diterima
$query = "SELECT o.*, p.name AS product_name, u.username, o.created_at FROM orders o 
          JOIN products p ON o.product_id = p.id 
          JOIN users u ON o.user_id = u.id 
          WHERE o.shipping_status != 'delivered'"; // Hanya ambil yang belum diterima
$stmt = $pdo->prepare($query);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil data penjualan terbaru
$sales_query = "SELECT p.name AS product_name, SUM(o.quantity) AS total_sold, SUM(o.quantity * p.price) AS total_price, DATE(o.created_at) AS purchase_date FROM orders o JOIN products p ON o.product_id = p.id GROUP BY p.id, DATE(o.created_at)";
$sales_stmt = $pdo->prepare($sales_query);
$sales_stmt->execute();
$sales_data = $sales_stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung total penjualan dan total harga
$total_sales = 0;
$total_revenue = 0;
foreach ($sales_data as $sale) {
    $total_sales += $sale['total_sold'];
    $total_revenue += $sale['total_price'];
}

// Hitung keuntungan/rugi (misalnya, jika ada biaya tetap atau variabel)
$costs = 1000; // Misalnya, biaya tetap
$profit_loss = $total_revenue - $costs;

// Proses update status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'], $_POST['shipping_status'])) {
    $order_id = $_POST['order_id'];
    $shipping_status = $_POST['shipping_status'];

    // Update status pengiriman
    $query = "UPDATE orders SET shipping_status = :shipping_status WHERE id = :order_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'shipping_status' => $shipping_status,
        'order_id' => $order_id
    ]);

    // Redirect untuk menghindari pengiriman ulang form
    header("Location: track_orders.php");
    exit();
}

// Ambil data pesanan per hari
$daily_orders_query = "SELECT DATE(created_at) AS order_date, COUNT(*) AS total_orders FROM orders GROUP BY order_date ORDER BY order_date";
$daily_orders_stmt = $pdo->prepare($daily_orders_query);
$daily_orders_stmt->execute();
$daily_orders_data = $daily_orders_stmt->fetchAll(PDO::FETCH_ASSOC);

// Siapkan data untuk grafik
$order_dates = array_column($daily_orders_data, 'order_date');
$total_orders = array_column($daily_orders_data, 'total_orders');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pelacakan Pesanan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .order {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .order:hover {
            transform: translateY(-5px);
        }
        .container {
            margin-top: 20px;
        }
        h1, h2 {
            color: #007bff;
        }
        .table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Daftar Pesanan</h1>
        <?php if (count($orders) > 0): ?>
            <?php foreach ($orders as $order): ?>
                <div class="order mb-4 p-4 border rounded">
                    <h2 class="mb-2">Produk: <?php echo htmlspecialchars($order['product_name']); ?></h2>
                    <p>Pengguna: <?php echo htmlspecialchars($order['username']); ?></p>
                    <p>Jumlah: <?php echo htmlspecialchars($order['quantity']); ?></p>
                    <p>Tanggal Pesan: <?php echo htmlspecialchars($order['created_at']); ?></p>
                    <p>Kode Pelacakan: <?php echo htmlspecialchars($order['tracking_code']); ?></p>
                    <p>Status Pengiriman: <?php echo htmlspecialchars($order['shipping_status']); ?></p>

                    <form action="track_orders.php" method="post">
                        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                        <select name="shipping_status" class="form-select mb-3">
                            <option value="pending" <?php echo $order['shipping_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="in transit" <?php echo $order['shipping_status'] == 'in transit' ? 'selected' : ''; ?>>Di Jalan</option>
                            <option value="delivered" <?php echo $order['shipping_status'] == 'delivered' ? 'selected' : ''; ?>>Diterima</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">Tidak ada pesanan yang ditemukan.</p>
        <?php endif; ?>

        <h1 class="text-center mb-4">Laporan Penjualan</h1>

        <canvas id="salesChart" width="400" height="200"></canvas>
        <script>
            const ctx = document.getElementById('salesChart').getContext('2d');
            const labels = <?php echo json_encode(array_column($sales_data, 'purchase_date')); ?>;
            const data = {
                labels: labels,
                datasets: [{
                    label: 'Total Terjual',
                    data: <?php echo json_encode(array_column($sales_data, 'total_sold')); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            };
            const salesChart = new Chart(ctx, {
                type: 'bar',
                data: data,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>

        <h2 class="text-center mt-4 mb-2">Detail Penjualan per Tanggal</h2>
        <table class="table table-striped">
            <tr>
                <th>Produk</th>
                <th>Total Terjual</th>
                <th>Total Harga</th>
                <th>Tanggal Pembelian</th>
            </tr>
            <?php foreach ($sales_data as $sale): ?>
            <tr>
                <td><?php echo htmlspecialchars($sale['product_name']); ?></td>
                <td><?php echo htmlspecialchars($sale['total_sold']); ?></td>
                <td>Rp <?php echo number_format($sale['total_price'], 2, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($sale['purchase_date']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="dashboard.php" class="btn btn-secondary mt-4">Kembali ke Dashboard Admin</a>
    </div>
</body>
</html>
