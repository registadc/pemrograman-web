<?php
require "../crud/functions.php";

$nama = $_POST["nama"];
$nilai = $_POST["nilai"];
$query = "INSERT INTO siswa01 values('','$nama','$nilai')";
mysqli_query($conn,$query);

require "index.php";

?>