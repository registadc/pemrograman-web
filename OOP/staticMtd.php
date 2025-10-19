<!DOCTYPE html>
<html>
<body>

<?php
class greeting {
  public static function welcome() {
    echo "Hello World!";
  }

  public static function oke() {
    echo "saya sedang belajar php!";
  }

  public function __construct() {
    self::welcome();
    self::oke();
  }
}

new greeting();
?>
 
</body>
</html>