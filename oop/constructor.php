<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constructor</title>
</head>
<body>
    <?php
    // class
    class Fruit{
        // Properties
        public $name;
        public $color;
        // Method to set the properties
        function __construct($name, $color){
            $this->name = $name;
            $this->color = $color;
        }
        // Method to display the properties
        function get_details(){
            echo "Name: " . $this->name . ". Color: " . $this->color . ".<br>";
        }
    };

    $apple = new Fruit("Apple", "Red");
    $apple->get_details();

    $banana = new Fruit("Banana", "Yellow");
    $banana->get_details();


    ?>
</body>
</html>