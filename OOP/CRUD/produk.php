<?php
require_once "koneksi.php";

class Produk {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conn;
    }

    // CREATE
    public function tambah($merk, $harga, $stok) {
        $stmt = $this->db->prepare("INSERT INTO sepatu (merk, stok, harga) VALUES (?, ?, ?)");
        $stmt->bind_param("sdi", $merk, $stok, $harga);
        return $stmt->execute();
    }

    // READ
    public function semua() {
    $result = $this->db->query("SELECT * FROM sepatu ORDER BY id_sepatu DESC");
    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}


    // UPDATE
    public function ubah($id_sepatu, $merk, $stok, $harga) {
        $stmt = $this->db->prepare("UPDATE produk SET merk=?, stok=?, harga=? WHERE id_sepatu=?");
        $stmt->bind_param("sdii", $merk, $stok, $harga, $id_sepatu);
        return $stmt->execute();
    }

    // DELETE
   public function hapus($id) {
    // Hapus detail penjualan dulu
    $this->db->query("DELETE FROM penjualan_detail WHERE id_sepatu = $id");
    // Lalu hapus sepatu
    $stmt = $this->db->prepare("DELETE FROM sepatu WHERE id_sepatu=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

}
?>
