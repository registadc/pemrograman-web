<?php
class fruit01{
    // properties
    public $name;
    public $color;
    public $price;

    // methods
    function set_price($price){
        $this->price=$price;
     }
    function set_name($name){
        $this->name = $name;
    }

    function set_color($color){
        $this->color = $color;
    }

    function get_name(){
        echo $this->name;
        echo "<br>";
        return $this->name;
    }

    function get_color(){
        return $this->color;
    }
}

$apel = new fruit01();
$apel->set_name('Apel');
$apel->get_name();

echo "<br>";
echo "<hr>";

$apel->set_color(color: 'merah');
echo $apel->get_color();
// echo "Langsung Cetak";
// echo "<br>";
// $apel->get_name();
?>