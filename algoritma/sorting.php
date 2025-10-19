<?php
$angka = [2, 1];

for ($i = 0; $i < count(value: $angka); $i++){
    if($angka[$i]<$angka[$i++]){
        $bilkecil = $angka[$i];
        echo $bilkecil;
    }else{
        $bilkecil = $angka[$i];
        echo $bilkecil;
    }
}


?>