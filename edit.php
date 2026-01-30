<?php
include '../db.php';
$id = $_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE products SET
        name='$_POST[name]',
        price='$_POST[price]',
        emoji='$_POST[emoji]',
        `desc`='$_POST[desc]'
        WHERE id=$id
    ");
    header("Location: index.php");
}
?>

<h2>Edit Produk</h2>
<form method="post">
    Nama <br><input name="name" value="<?= $p['name'] ?>"><br><br>
    Harga <br><input name="price" value="<?= $p['price'] ?>"><br><br>
    Emoji <br><input name="emoji" value="<?= $p['emoji'] ?>"><br><br>
    Deskripsi <br><textarea name="desc"><?= $p['desc'] ?></textarea><br><br>
    <button name="update">Update</button>
</form>
