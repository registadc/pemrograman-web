<?php
class fruit01{
    // properties
    public $name;
    public $color;
    public $price;
    // public $info;

    // methods
    function set_price($price){
        $this->price = $price;
     }

    //  function set_info($price){
    //     $this->price = $price;
    //  }
    function set_name($name){
        $this->name = $name;
    }

    function set_color($color){
        $this->color = $color;
    }

    function get_name(){
        echo $this->name;
        // echo "<br>";
        return $this->name;
    }

    function get_color(){
        return $this->color;
    }

    function get_price(){
        return $this->price;
    }


}

$apel = new fruit01();
$apel->set_name('Apel');
$apel->get_name();

$apel->set_color(color: 'merah');
echo $apel->get_color();

echo " harganya ";
$apel->set_price(price: '2000');
echo $apel->get_price();
?>