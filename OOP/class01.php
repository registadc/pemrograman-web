<?php
// class
class Buah{
    // properti // access modifier
    public $nama;
    public $warna;
    public $weight;
    public $price;

    //constructor
    public function __construct($nama,$warna,$weight,$price){
        $this->nama=$nama;
        $this->warna=$warna;
        $this->weight=$weight;
        $this->price=$price;
    }

    public function __construct01(){
        
    }
    

    // method
    function set_nama($nama){
        $this->nama = $nama;
    }

    function get_nama(){
        return $this->nama;
    }
    function info(){
        echo "{$this->nama} berwarna {$this->warna}{$this->weight}harganya{$this->price}";
    }
}

// object, apel itu bagian dari class buah
// $apel = new Buah("apel","merah");

// abstract
// interface
// inheritance
// overide
// polimorfisme

?>