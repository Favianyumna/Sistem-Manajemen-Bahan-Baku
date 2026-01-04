<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil notifikasi dari database
$query = "SELECT * FROM notifications ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Pesanan</title>
</head>
<body>
    <h1>Notifikasi Pesanan</h1>
    <?php if (count($notifications) > 0): ?>
        <?php foreach ($notifications as $notification): ?>
            <div class="notification">
                <p><?php echo htmlspecialchars($notification['message']); ?></p>
                <p>Tanggal: <?php echo htmlspecialchars($notification['created_at']); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Tidak ada notifikasi baru.</p>
    <?php endif; ?>
</body>
</html>
