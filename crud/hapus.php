<?php
require "../crud/functions.php";


$id = $_GET["id"];
$query = "DELETE FROM siswa01 WHERE id = $id";
mysqli_query($conn,$query);

require "index.php";

?>


