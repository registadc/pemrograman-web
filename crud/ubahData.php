<?php
require "../crud/functions.php";


$id    = $_GET['id'];
$nama  = $_GET['nama'];
$nilai = $_GET['n_mtk'];

$result = mysqli_query($conn, "UPDATE siswa01 SET nama='$nama', n_mtk='$nilai' WHERE id='$id'");

if($result){
    header("Location: index.php?edit=sukses");
} else {
    header("Location: index.php?edit=gagal");
}
exit;

?>
