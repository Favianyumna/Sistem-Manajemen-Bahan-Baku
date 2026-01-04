<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Ambil informasi pesanan
    $query = "SELECT * FROM orders WHERE id = :order_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['order_id' => $order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        // Kirim kode pelacakan ke pengguna
        echo "Pembelian berhasil! Kode pelacakan: " . htmlspecialchars($order['tracking_code']);
        
        // Tautan ke halaman pelacakan pesanan
        echo '<br><a href="track_order.php?tracking_code=' . htmlspecialchars($order['tracking_code']) . '">Lihat Status Pesanan</a>';
        
        // Redirect ke halaman pelacakan pesanan
        // header("Location: track_order.php?tracking_code=" . htmlspecialchars($order['tracking_code']));
        // exit();
    } else {
        echo "Pesanan tidak ditemukan.";
    }
} else {
    echo "Metode tidak diizinkan.";
}
?>
