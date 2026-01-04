<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Cek jika ada nama barang yang akan dihapus
if (isset($_GET['name'])) {
    $product_name = $_GET['name'];

    // Ambil ID produk berdasarkan nama
    $query = "SELECT id FROM products WHERE name = :name";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['name' => $product_name]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        $product_id = $product['id'];

        // Hapus semua pesanan terkait
        $delete_orders_query = "DELETE FROM orders WHERE product_id = :product_id";
        $delete_orders_stmt = $pdo->prepare($delete_orders_query);
        $delete_orders_stmt->execute(['product_id' => $product_id]);

        // Hapus produk
        $delete_product_query = "DELETE FROM products WHERE id = :id";
        $delete_product_stmt = $pdo->prepare($delete_product_query);
        $delete_product_stmt->execute(['id' => $product_id]);

        echo "Produk dan pesanan terkait telah dihapus.";
    } else {
        echo "Produk tidak ditemukan.";
    }
} else {
    echo "Nama produk tidak diberikan.";
}

// Proses hapus jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    $item_name = $_POST['name'];

    // Hapus barang dari database
    $query = "DELETE FROM products WHERE name = :name"; // Ganti 'products' dengan nama tabel yang sesuai
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':name', $item_name);
    if ($stmt->execute()) {
        echo "Barang berhasil dihapus.";
        // Redirect ke halaman yang sesuai setelah penghapusan
        header("Location: dashboard.php"); // Ganti dengan halaman yang sesuai
        exit();
    } else {
        echo "Gagal menghapus barang.";
    }
}
?>
<a href="dashboard.php">Kembali ke Dashboard</a>
