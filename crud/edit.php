<?php
require "../crud/functions.php";
$id = $_GET['id'];

$siswa = query("SELECT * FROM siswa01");
// $result = mysqli_query($conn,$query);

if(isset($_POST["submit"])){
    if(ubah($_POST>0)){
        echo "
        <script>
            alert('data berhasil diubah');
            document.location.href = 'index.php';
        </script> 
        ";
    }
}else{
    echo "
     <script>
            alert('data berhasil diubah');
            document.location.href = 'index.php';
        </script> 
    ";
}

// $rows = [];
// while ($row = mysqli_fetch_assoc($result)) {
//     $rows[] = $row;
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
    <form action="ubahData.php" method="GET">
        <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
        
        <label for="">Nama</label>
        <input type="text" name="nama" value="<?= $siswa['nama'] ?>"><br>

        <label for="">Nilai Matematika</label>
        <input type="number" name="n_mtk" value="<?= $siswa['n_mtk'] ?>"><br>

        <input type="submit" value="Ubah"><br><br>
    </form>
</body>
</html>

