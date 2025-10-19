<?php
require_once "Produk.php";
$produk = new Produk();

// $produk = query("SELECT * FROM siswa01");


// Hapus
if (isset($_GET['hapus'])) {
    $produk->hapus($_GET['hapus']);
    header("Location: index.php");
    exit;
}

$data = $produk->semua();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD OOP PHP</title>
    
</head>
<body>
    <h2 align="center">Daftar Produk</h2>

    <!-- Tabel Produk -->
     <a href="tambah.php">Tambah Data</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Merk</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($data as $row): ?>
        <tr>
            <td><?= $row['id_sepatu']; ?></td></td>
            <td><?= $row['merk']; ?></td>
            <td><?= $row['stok'] ?></td>
            <td><?= $row['harga'] ?></td>
           <td>
                <a href="edit.php?id_sepatu=<?= $row['id_sepatu']; ?>">Edit</a> | 
                <a href="index.php?hapus=<?= $row['id_sepatu']; ?>" 
                onclick="return confirm('Yakin hapus data ini?');">
                Hapus
                </a>

            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
