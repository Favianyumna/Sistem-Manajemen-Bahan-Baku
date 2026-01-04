<?php
session_start();
require_once '../config.php'; // Menggunakan file config.php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Proses upload jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $itemName = $_POST['item_name'];
    $itemDescription = $_POST['item_description'];
    $itemStatus = $_POST['item_status'];
    $itemPrice = $_POST['item_price'];
    $targetDir = "../assets/images/"; // Folder untuk menyimpan gambar
    $targetFile = $targetDir . basename($_FILES["item_image"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $uploadOk = 1;

    // Cek apakah file gambar adalah gambar sebenarnya
    $check = getimagesize($_FILES["item_image"]["tmp_name"]);
    if ($check === false) {
        echo "File yang diupload bukan gambar.";
        $uploadOk = 0;
    }

    // Cek ukuran file
    if ($_FILES["item_image"]["size"] > 500000) { // Maksimal 500KB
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
        if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $targetFile)) {
            // Simpan informasi barang ke database
            $query = "INSERT INTO products (name, image, description, status, price) VALUES (:name, :image, :description, :status, :price)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                'name' => $itemName,
                'image' => 'assets/images/' . basename($_FILES["item_image"]["name"]),
                'description' => $itemDescription,
                'status' => $itemStatus,
                'price' => $itemPrice
            ]);
            echo "File ". htmlspecialchars(basename($_FILES["item_image"]["name"])). " telah diupload.";
        } else {
            echo "Maaf, terjadi kesalahan saat mengupload file.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Barang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        .upload-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: white;
            margin: 50px auto;
            max-width: 500px;
        }
        .upload-form input[type="text"],
        .upload-form input[type="file"],
        .upload-form input[type="number"] {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
        }
        .upload-form input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .upload-form input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .back-link {
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="upload-form">
        <h1>Upload Barang</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="item_name" placeholder="Nama Barang" required>
            <input type="text" name="item_description" placeholder="Deskripsi Barang" required>
            <input type="text" name="item_status" placeholder="Status Barang" required>
            <input type="number" name="item_price" placeholder="Harga Barang" required>
            <input type="file" name="item_image" required>
            <input type="submit" value="Upload">
        </form>
        <a href="dashboard.php" class="back-link">Kembali ke Dashboard</a>
    </div>
</body>
</html>
