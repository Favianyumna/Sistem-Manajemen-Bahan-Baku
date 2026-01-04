<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'], $_POST['shipping_status'])) {
    $order_id = $_POST['order_id'];
    $shipping_status = $_POST['shipping_status'];

    // Update status pengiriman
    $query = "UPDATE orders SET shipping_status = :status WHERE id = :order_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'status' => $shipping_status,
        'order_id' => $order_id
    ]);

    // Jika status diupdate menjadi 'delivered', kita bisa menghapus pesanan dari tampilan
    if ($shipping_status === 'delivered') {
        // Logika untuk menghapus pesanan dari tampilan (jika diperlukan)
        // Namun, kita tidak akan menghapus dari database untuk menjaga laporan
    }

    header("Location: track_orders.php"); // Redirect kembali ke halaman pelacakan pesanan
    exit();
} else {
    echo "Metode tidak diizinkan.";
}
?>
