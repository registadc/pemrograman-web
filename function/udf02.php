<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    global $hasil;
        function sum($x, $y) {
        $z = $x + $y;
        $hasil = $z;
        return $z;
        }

        function luasST($a,$t){
            $l = 0.5 * $a * $t;
            return $l;
        }

        echo "5 + 10 = " . sum(5, 10) . "<br>";
        echo "7 + 13 = " . sum(7, 13) . "<br>";
        echo "2 + 4 = " . sum(2, 4) . "<br>";
        echo "segititga dengan alas = 1 + tinggi = 3 =" . luasST(1,3);

    ?>
   
</body>
</html>