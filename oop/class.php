<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>class</title>
</head>
<body>
    <?php
    // class
    class Fruit{
        // Properties
        public $name;
        public $color;
        // Method to set the properties
        function set_details($name, $color){
            $this->name = $name;
            $this->color = $color;
        }
        // Method to display the properties
        function get_details(){
            echo "Name: " . $this->name . ". Color: " . $this->color . ".<br>";
        }
    };
    // create a object named $apple
    $apple = new Fruit();
    $apple->set_details("Apple", "Red");
    $apple->get_details();
    // var_dump($apple instanceof Fruit);

    // create a object named $banana
    $banana = new Fruit();
    $banana->set_details("Banana", "Yellow");
    $banana->get_details();
    ?>
</body>
</html>