<?php
include '../db.php';

if (isset($_POST['simpan'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $emoji = $_POST['emoji'];
    $desc  = $_POST['desc'];

    $query = "INSERT INTO products (name, price, emoji, `desc`)
              VALUES ('$name', '$price', '$emoji', '$desc')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }
        form {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }
        button {
            background: #0057e7;
            color: white;
            border: none;
            cursor: pointer;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #0057e7;
        }
    </style>
</head>
<body>

<h2 style="text-align:center">Tambah Produk</h2>

<form method="post">
    <input type="text" name="name" placeholder="Nama Produk" required>
    <input type="number" name="price" placeholder="Harga" required>
    <input type="text" name="emoji" placeholder="Emoji (contoh: 🎮)" required>
    <textarea name="desc" placeholder="Deskripsi Produk" required></textarea>
    <button type="submit" name="simpan">Simpan</button>
</form>

<p style="text-align:center">
    <a href="index.php">← Kembali ke Admin</a>
</p>

</body>
</html>
