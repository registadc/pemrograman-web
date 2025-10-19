<?php
require "../public/function.php";
$nama = $_POST['nama'];
$nilai = $_POST['n_mtk'];

$query = "INSERT INTO siswa01 VALUES ('','$nama','$nilai') ";
$result = mysqli_query($conn, $query);

if($result){
    header ("location:index.php?tambah=sukses");
    exit;
}else{
    header ("location:index.php?tambah=gagal");
    exit;
}
?>
