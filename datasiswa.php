<?php

$siswa = array(
    array(
        "id" => 1,
        "nis" => "18470",
        "nisn" => "92227979",
        "nama" => "Adelia Safitri",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 2,
        "nis" => "18471",
        "nisn" => "89034367",
        "nama" => "Ahdza May Nur Farizi",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 3,
        "nis" => "18472",
        "nisn" => "74037524",
        "nama" => "Aidha Rahmawati",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 4,
        "nis" => "18473",
        "nisn" => "89404267",
        "nama" => "Aisyah Altho Funisa",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 5,
        "nis" => "18474",
        "nisn" => "72864904",
        "nama" => "Al Zaki Ibra Ramadani",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 6,
        "nis" => "18475",
        "nisn" => "87066264",
        "nama" => "Alexander Fortuna Nur Zulkarnain",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 7,
        "nis" => "18476",
        "nisn" => "76964248",
        "nama" => "Annazaidatul Nur Fu'aini",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 8,
        "nis" => "18477",
        "nisn" => "71750471",
        "nama" => "Asad Tevy Ramadhan",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 9,
        "nis" => "18478",
        "nisn" => "81399429",
        "nama" => "Azrril Diki Saputra",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 10,
        "nis" => "18479",
        "nisn" => "83134903",
        "nama" => "Dinda Sania Maghfira",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 11,
        "nis" => "18480",
        "nisn" => "89643786",
        "nama" => "Elza Rahmawati",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 12,
        "nis" => "18481",
        "nisn" => "86619828",
        "nama" => "Eva Nur Aisyah",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 13,
        "nis" => "18482",
        "nisn" => "86277133",
        "nama" => "Fadwa Pamulasih",
        "jk" => "Perempuan"
    ),
    array(
        "id" => 14,
        "nis" => "18483",
        "nisn" => "88204486",
        "nama" => "Fahmi Dwi Santoso",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 15,
        "nis" => "18484",
        "nisn" => "84663307",
        "nama" => "Faqih Rizqi Nugraha",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 16,
        "nis" => "18485",
        "nisn" => "86590100",
        "nama" => "Fauzan Ristian",
        "jk" => "Laki-Laki"
    ),
    array(
        "id" => 17,
        "nis" => "18486",
        "nisn" => "3088188425",
        "nama" => "Fikri Val Nabil",
        "jk" => "Laki-Laki"
    )
);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
     <div class="card shadow-lg">
         <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Daftar Data Siswa</h4>
        </div>

        <table class="table table-hover align-middle">
            <tr>
                <th>ID</th>
                <th>NIS</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>


            <tr>
            <?php foreach($siswa as $m){
                foreach($m as $d) { ?>
                    <td><?=$d; ?></td>
                <?php  } ?>
                <td>
                    <a href="edit.php?id=<?= $m['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                    <a href="delete.php?id=<?= $m['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                </td>
                </tr>
            <?php
            }
            ?>
        </table>
    </div>
</div>
   
</body>
</html>