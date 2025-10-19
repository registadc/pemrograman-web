<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class fruitinherit01 {
        public $name;
        public $color;
        public function __construct($name,$color){
            $this->name = $name;
            $this->color = $color;
        }
        public function intro(){
            echo "The fruit is {$this->name} and the color {$this->color}";
        }
    }

    //strawberry it inherited from fruit
    class strawberry extends fruitinherit01{
        public function message(){
            echo "Am i a fruit or a berry? ";
        }
    }

    $strawberry = new strawberry("Strawberry","red");
    $strawberry->message();
    $strawberry->intro();

    ?>
</body>
</html>