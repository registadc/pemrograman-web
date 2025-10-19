<?php
require_once "Produk.php";
$produk = new Produk();

// Tambah
if (isset($_POST['tambah'])) {
    $produk->tambah($_POST['nama'], $_POST['harga'], $_POST['stok']);
    header("Location: index.php");
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Form Tambah -->
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="number" step="0.01" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>

</body>
</html>