<?php
error_reporting(1);

function cekTombol() {
    if (isset($_GET['tombol01'])) {
        echo $_GET['nama'] ?? '';
        echo $_GET['alamat'] ?? '';
    }
}




?>