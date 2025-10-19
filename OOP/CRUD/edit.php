<?php
require_once "Produk.php";
$produk = new Produk();

// Ubah
if (isset($_POST['ubah'])) {
    $produk->ubah($_POST['id'], $_POST['nama'], $_POST['harga'], $_POST['stok']);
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
    <!-- Form Edit -->
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id_sepatu" value="<?= $row['id_sepatu'] ?>">
                    <input type="text" name="merk" value="<?= $row['merk'] ?>" required>
                    <input type="number" name="stok" value="<?= $row['stok'] ?>" required>
                    <input type="number" step="0.01" name="harga" value="<?= $row['harga'] ?>" required>
                    <button type="submit" name="ubah">Ubah</button>
                </form>
</body>
</html>