<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Modifier</title>
</head>
<body>
    <?php
    class Fruit{
        protected $name;
        public function setType($name){
            $this->name = $name;
        }
    }

    class Apple extends Fruit{
        public function getType(){
            echo "Name: " . $this->name . ".";
        }
    }

    $apple = new Apple();
    $apple->setType("Apple");
    $apple->getType();
    ?>
</body>
</html>