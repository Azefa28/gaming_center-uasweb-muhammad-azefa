<?php
include '../db.php';

$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        a.btn {
            background: #0057e7;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #0057e7;
            color: white;
        }
        .hapus {
            background: #e74c3c;
        }
        .edit {
            background: #f39c12;
        }
    </style>
</head>
<body>

<h1>Admin Panel - Data Produk</h1>

<a href="tambah.php" class="btn">+ Tambah Produk</a>

<table>
    <tr>
        <th>No</th>
        <th>Emoji</th>
        <th>Nama Produk</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($p = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td style="font-size:30px"><?= $p['emoji'] ?></td>
        <td><?= $p['name'] ?></td>
        <td><?= $p['desc'] ?></td>
        <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
        <td>
            <a href="edit.php?id=<?= $p['id'] ?>" class="btn edit">Edit</a>
            <a href="hapus.php?id=<?= $p['id'] ?>" 
               class="btn hapus"
               onclick="return confirm('Yakin hapus produk ini?')">
               Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
