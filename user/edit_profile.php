<?php
session_start();
require_once '../config.php'; // Koneksi ke database

if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID pengguna dari URL
$user_id = $_GET['id'] ?? null;
if (!$user_id) {
    echo "ID pengguna tidak ditemukan.";
    exit();
}

// Ambil data pengguna dari database
$query = "SELECT * FROM users WHERE id = :user_id";
$stmt = $pdo->prepare($query);
$stmt->execute(['user_id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    exit();
}

// Proses update data pengguna
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['username'])) {
        $username = $_POST['username'];

        // Update username
        $query = "UPDATE users SET username = :username WHERE id = :user_id";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'username' => $username,
            'user_id' => $user_id
        ]);
    }

    // Proses upload gambar
    if (isset($_FILES['profile_picture'])) {
        $targetDir = "../assets/images/profiles/"; // Folder untuk menyimpan gambar
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Buat folder jika belum ada
        }
        $targetFile = $targetDir . basename($_FILES["profile_picture"]["name"]);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $uploadOk = 1;

        // Cek apakah file gambar adalah gambar sebenarnya
        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check === false) {
            echo "File yang diupload bukan gambar.";
            $uploadOk = 0;
        }

        // Cek ukuran file
        if ($_FILES["profile_picture"]["size"] > 500000) { // Maksimal 500KB
            echo "Maaf, ukuran file terlalu besar.";
            $uploadOk = 0;
        }

        // Cek format file
        if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
            echo "Maaf, hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
            $uploadOk = 0;
        }

        // Cek apakah $uploadOk di-set ke 0 oleh kesalahan
        if ($uploadOk == 0) {
            echo "Maaf, file tidak dapat diupload.";
        } else {
            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFile)) {
                // Simpan path gambar ke database
                $query = "UPDATE users SET profile_picture = :profile_picture WHERE id = :user_id";
                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    'profile_picture' => 'assets/images/profiles/' . basename($_FILES["profile_picture"]["name"]),
                    'user_id' => $user_id
                ]);
            } else {
                echo "Maaf, terjadi kesalahan saat mengupload file.";
            }
        }
    }

    header("Location: user_profile.php?id=" . $user_id); // Redirect ke profil pengguna
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Profil</h1>
        <form action="edit_profile.php?id=<?php echo $user['id']; ?>" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="profile_picture" class="form-label">Unggah Foto Profil</label>
                <input type="file" name="profile_picture" id="profile_picture" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Perbarui</button>
            <a href="user_profile.php?id=<?php echo $user['id']; ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
