<?php
require "tambah.php";
$conn = mysqli_connect("localhost","root","","xiirpl1");
$query = "INSERT INTO crud01 values('','$nama','$alamat')";

if(isset($_GET['btnKirim'])){
    $nama = $_GET["nama"];
    $alamat = $_GET["alamat"];
    mysqli_query($conn,$query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
</head>
<body>
    <h1>Mengisi Data</h1>
    <form action="" method="">
        <label for="name">Nama</label>
        <input type="text" name="nama" id="name">

        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat" cols="30" rows="10"></textarea>
        

        <input type="submit" name="tombol01">
        <button type="submit" name="tombol01">Kirim</button>
    </form>
</body>
</html>