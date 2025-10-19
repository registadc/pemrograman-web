<?php
// Parent Class
class Orang {
    public $nama;
    public $tinggi;

    public function __construct($nama, $tinggi) {
        $this->nama = $nama;
        $this->tinggi = $tinggi;
    }
}

// Class anak (inherit dari Orang)
class Siswa extends Orang {
    public $nilaiPHP;

    public function __construct($nama, $tinggi, $nilaiPHP) {
        parent::__construct($nama, $tinggi);
        $this->nilaiPHP = $nilaiPHP;
    }

    public function getKeterangan() {
        return "{$this->nama} bertinggi badan {$this->tinggi} cm, nilai PHP-nya {$this->nilaiPHP}";
    }
}

// Membuat objek siswa
$siswa = [
    new Siswa("Maulidya", 170, 90),
    new Siswa("Naura", 170, 90),
    new Siswa("Shen Fa", 170, 90),
    new Siswa("Lige", 170, 90),
    new Siswa("Pecheng", 170, 90),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tabel Siswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Daftar Siswa</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($siswa as $swa): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $swa->getKeterangan() ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
