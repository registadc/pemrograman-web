<?php
$id = 1;
$b = 0.1;
$c = false;
$d = "belajar PHP";
$e = "regista";
$f = "18496";
$g = "08/04/2008";
$h = "05.00";
//$i = "id";

$time =  strtotime('08/04/2008');
$newformat = date('y-m-d', $time);

$arr01 = array(1,0.1,false,"belajar PHP","regista","18496",$time, $newformat);
// for($j=0; $j<count($arr01); $j++){
//     echo $arr01[$j];
//     echo "<br><hr>";

// }

// foreach ($arr01 as $data) {
//     echo $data . "<br>";
//      echo "<br><hr>";
// }

// echo "hasil perintah while";
// echo "<br><hr>";
// $w=0;
// $y=count($arr01);
// while($w<$y){
//     echo $arr01[$w];
//     $w++;
// }



//var_dump($arr01);



?>