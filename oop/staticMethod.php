<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Static Method</title>
</head>
<body>
    <?php
    class greeting {
  // static method
    public static function welcome() {
        echo "Hello World!";
    }
}

// Call static method directly
greeting::welcome();

echo "<br>";
echo "<br>";
echo "<br>";

    class calc{
        // static method
        public static function sum($x, $y){
            return $x + $y ;
        }
    }

    // Call static method
    $result = calc::sum(20, 30);
    echo $result;

    echo "<br>";
    echo "<br>";
    echo "<br>";

    class domain{
        protected static function getWebsiteName(){
            return "w3schools.com";
        }
    }

    class domainW3 extends domain{
        public $websiteName;
        public function __construct(){
            $this->websiteName = parent::getWebsiteName();
        }
    }
    
    $domainW3 = new domainW3;
    echo $domainW3 -> websiteName;
    ?>
</body>
</html>