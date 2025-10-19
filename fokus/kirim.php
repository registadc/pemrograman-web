<?php
require_once "fungsiTombol.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <h1>Mengisi Data</h1>
    <form action="" method="">
        <label for="name">Nama</label>
        <input type="text" name="nama" id="name"><br><br>

        <label for="name">Alamat</label>
        <textarea name="alamat" id="" cols="30" rows="10"></textarea><br><br>

        <input type="submit" value="submit" name="tombol01">
        <button type="submit" name="tombol01">Kirim</button>
    </form><br>
    <?= "namanya = " . $nama . "dan alamatnya = " . $alamat; ?>
    <?php cekTombol(); ?>
</body>
</html>