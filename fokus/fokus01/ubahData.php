<?php
require "konek.php";


$id    = $_GET['id'];
$nama  = $_GET['nama'];

$result = mysqli_query($conn, "UPDATE fungsi SET nama='$nama', WHERE id='$id'");

if($result){
    header("Location: tampil.php?edit=sukses");
} else {
    header("Location: tampil.php?edit=gagal");
}
exit;

?>