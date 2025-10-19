<?php
require "../public/function.php";

$id = $_GET['id'];

$query = "DELETE FROM siswa WHERE id = $id";
$result = mysqli_query($conn,$query);

if($result){
    header ("location:index.php?hapus=sukses");
    exit;
}else{
    header ("location:index.php?hapus=gagal");
    exit;
}

?>