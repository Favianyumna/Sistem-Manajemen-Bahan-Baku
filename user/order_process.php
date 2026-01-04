<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Pastikan user_id ada dalam sesi
if (!isset($_SESSION['user_id'])) {
    echo "User ID tidak ditemukan. Silakan login kembali.";
    exit();
}

// Function to generate tracking code
function generateTrackingCode($length = 10) {
    return substr(str_shuffle(str_repeat("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ", $length)), 0, $length);
}

// Validasi input
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']);
    
    if ($quantity < 1) {
        echo "Jumlah pesanan tidak valid.";
        exit();
    }

    // Cek apakah sudah ada pesanan untuk produk ini
    $query = "SELECT * FROM orders WHERE product_id = :product_id AND user_id = :user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'product_id' => $product_id,
        'user_id' => $_SESSION['user_id'] // Pastikan user_id diambil dari sesi
    ]);
    $existing_order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing_order) {
        // Jika sudah ada, update jumlahnya
        $new_quantity = $existing_order['quantity'] + $quantity;
        $update_query = "UPDATE orders SET quantity = :quantity WHERE id = :order_id";
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->execute([
            'quantity' => $new_quantity,
            'order_id' => $existing_order['id']
        ]);
    } else {
        // Jika belum ada, simpan pesanan baru
        $tracking_code = generateTrackingCode(); // Fungsi untuk menghasilkan kode pelacakan
        $query = "INSERT INTO orders (product_id, user_id, quantity, tracking_code) VALUES (:product_id, :user_id, :quantity, :tracking_code)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'product_id' => $product_id,
            'user_id' => $_SESSION['user_id'], // Pastikan user_id diambil dari sesi
            'quantity' => $quantity,
            'tracking_code' => $tracking_code
        ]);
    }

    // Redirect ke daftar pesanan setelah berhasil
    header("Location: order_list.php");
    exit();
} else {
    echo "Data pesanan tidak lengkap.";
}

// Misalnya, saat admin mengubah status pengiriman
$query = "UPDATE orders SET shipping_status = :status WHERE id = :order_id";
$stmt = $pdo->prepare($query);
$stmt->execute([
    'status' => 'in transit', // atau 'delivered' jika sudah sampai
    'order_id' => $order_id // ID pesanan yang ingin diupdate
]);

// Setelah validasi login berhasil
$_SESSION['user_logged_in'] = true;
?>
