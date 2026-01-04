<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pengguna dari database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = :user_id";
$stmt = $pdo->prepare($query);
$stmt->execute(['user_id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .profile-container {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin: 50px auto;
            max-width: 600px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
        .profile-picture {
            max-width: 150px;
            border-radius: 50%;
        }
        .edit-icon {
            cursor: pointer;
            color: #007bff;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="profile-container">
            <h1>Profil Pengguna</h1>
            <?php if ($user['profile_picture']): ?>
                <img src="../<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Foto Profil" class="profile-picture">
            <?php else: ?>
                <p>Belum ada foto profil.</p>
            <?php endif; ?>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?>
                <a href="edit_profile.php?id=<?php echo $user['id']; ?>" class="edit-icon">
                    <i class="fas fa-edit"></i>
                </a>
            </p>
            <p><strong>ID Pengguna:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
            <p><strong>Tanggal Bergabung:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
            <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
