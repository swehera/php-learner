<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abstraction</title>
</head>
<body>
    <?php
    // Abstraction based class
    abstract class Car{
        public $name;
        //non abstration based method 
        public function __construction($name){
            $this->name = $name;
        }
        // abstraction based method
        abstract public function intro();
    }

    // Child class method - forces child classes to implement it
    class Audi extends Car{
        public function intro(){
            echo "I am audi <br>";
        }
    }

    class BMW extends Car{
        public function intro(){
            echo "I am bmw <br>";
        }
    }
    $audi = new Audi("Audi");
    $audi->intro();

    $bmw = new BMW("BMW");
    $bmw->intro();


    
    ?>
</body>
</html>