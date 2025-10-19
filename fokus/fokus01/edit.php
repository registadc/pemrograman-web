<?php
require "konek.php";
$id = $_GET['id'];

// Ambil data siswa sesuai id
$siswa = query("SELECT * FROM fungsi WHERE id = $id")[0];

if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "
        <script>
            alert('data berhasil diubah');
            document.location.href = 'tampil.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('data gagal diubah');
            document.location.href = 'tampil.php';
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
</head>
<body>
    <h1>Edit Data</h1>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
        
        <label for="">Nama</label>
        <input type="text" name="nama" value="<?= $siswa['nama'] ?>"><br>

        <button type="submit" name="submit">Ubah</button>
    </form>
</body>
</html>