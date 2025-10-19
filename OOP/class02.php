<?php
require "class01.php";

$penggemarjeruk = new Buah("jeruk","hijau ", "1kg ","7000");
$penggemarjeruk->set_nama("Jeruk");
$penggemarjeruk->get_nama();

// $nanas = new Buah("nanas","kuning ", "1kg ","7000");
// $nanas->set_nama("Nanas");
// $nanas->get_nama();
// echo "<br>";

$penggemarNanas = new Buah("nanas","kuning ", "1kg ","7000");
echo $penggemarNanas->nama;
echo "<br>";

echo $penggemarNanas->info();
echo "<br>";
echo $penggemarjeruk->info();



?>