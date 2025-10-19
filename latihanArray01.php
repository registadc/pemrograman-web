<?php
$arrBuku = array("Pemrograman OOP", "Elex Media Komputindo",1000,"100%");
$c = count($arrBuku);
echo $c;
echo "<br><br>";

$arrBuku01 = ["Pemrograman web", "Andy Offset", 2000, "50%"];
$arrMulti01 = [
    [1.,"Pemrograman OOP", "Elex Media Komputindo", 1000, "10%"],
    [2.,"Pemrograman web", "Andy Offset", 1100, "50%"],
    [3.,"Hujan", "Tere liye", 2000, "15%"],
    [4.,"Buku cerita ", "Regista", 3000, "5%"],
    [5.,"Hujan", "Tere liye", 2000, "15%"]
];

    $b = count($arrMulti01);
    echo  $b;
    // $b[0][0]
    // $b[0][1]
    // $b[0][2]
    // $b[0][3]
    


    // for($b=0;$b<count($arrMulti01);$b++){
    //     //for()
    // }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Array</title>
</head>
<body>
    <h1>Data Array</h1>
    <a href="">Tambah data</a>
    <table border="1">
        <tr>
            <td>No</td>
            <td>Judul Buku</td>
            <td>Penerbit</td>
            <td>Harga</td>
            <td>Diskon</td>
            <td colspan="2">Status</td>
        </tr>
        
        <?php
        for($b=0;$b<count($arrMulti01);$b++) :?>
            <tr>
             <td><?= $arrMulti01[$b][0];?></td>
            
                <?php for($d=1; $d<5; $d++):?>
                <td><?= $arrMulti01[$b][$d];?></td>
                <?php endfor; ?>
            
            <td><a href="">Edit</a></td>
            <td><a href="">Delete</a></td>
        <?php endfor; ?>

        </tr>
    </table>

<br>

    <table border="1">
        <tr>
            <td>No</td>
            <td>Judul Buku</td>
            <td>Penerbit</td>
            <td>Harga</td>
            <td>Diskon</td>
            <td colspan="2">Status</td>
        </tr>
        
        <?php
        $e = 1;
        foreach ($arrMulti01 as $arr1) :?>
            <tr>
            <?php foreach($arr1 as $data):?>

                <td><?= $data;?></td>
                <?php endforeach; ?>
            
            <td><a href="">Edit</a></td>
            <td><a href="">Delete</a></td>
        <?php endforeach; ?>

        </tr>
    </table>
</body>
</html>