<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inheritance</title>
</head>
<body>
    <?php
   class Fruit{
    public $name;
    public $color;

    public function __construct($name, $color){
        $this->name = $name;
        $this->color = $color;
    }
    protected function intro(){
        echo "Fruit Name : ". $this->name . "<br>";
        echo "Fruit Color : ". $this->color . "<br>";
    }
   }

   class Strawberry extends Fruit{
        public function message(){
            // Call protected method from within derived class - OK
            $this->intro();
            echo "I am Strawberry ";
        
        }
   }

   $strawberry = new Strawberry("Strawberry", "Red");
//    $strawberry->intro(); // not working cause is protected
   $strawberry->message();
    ?>
</body>
</html>