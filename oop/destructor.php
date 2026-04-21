<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destructor</title>
</head>
<body>
    <?php
    // class
    class Fruit{
        // Properties
        public $name;
        public $color;
        // Cosntrunctor method
        function __construct($name, $color){
            $this->name = $name;
            $this->color = $color;
        }
        // Destructor Method
        function __destruct(){
            echo "Name: " . $this->name . ". Color: " . $this->color . ".<br>";
        }
    };

    $apple = new Fruit("Apple", "Red");
    // $apple->get_details(); // now need for dectructor method

    $banana = new Fruit("Banana", "Yellow");
    // $banana->get_details(); // now need for dectructor method


    ?>
</body>
</html>