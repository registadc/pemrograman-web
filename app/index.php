<?php
require "../public/function.php";

// $query = "SELECT * FROM siswa";

// $result = mysqli_query($conn,$query);
// while($row = mysqli_fetch_assoc($result)){
//     $rows[] = $row;
// }


$siswa =  query("SELECT * FROM siswa01");

$no = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Table</title>
</head>
<body>
    <h1>Daftar Nilai TKA Matematikan</h1>
    <br>
    <a href="formtambah.php">Tambah data nilai</a>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Nilai Matematika</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($siswa as $row) : 
            $id = $row["id"];
            if ($row["n_mtk"] >= 50){
                $keterangan = "Lulus";
            }else{
                $keterangan = "Belum lulus";
            }
        ?>
        
            <tr>
                <td><?= $no++ ?> </td>
                <td><?=$row["nama"]; ?></td>
                <td><?=$row["n_mtk"]; ?></td>
                <td><?= $keterangan;?></td>
                <td>
                    <a href="edit.php?id=<?=$id; ?>">edit</a>
                    <a href="hapus.php?id=<?=$id; ?>">hapus</a>
                </td>
            </tr>
       <?php endforeach ?>
    </table>
</body>
</html>