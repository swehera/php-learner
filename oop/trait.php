<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Trait </title>
</head>
<body>
    <?php
    trait messages{
        public function message1(){
            echo "This is message one" ."<br>";
        }
        public function message2(){
            echo "This is message two"."<br>";
        }
        public function message3(){
            echo "This is message three"."<br>";
        }
    }

    class WelcomeOne{
        use messages;
    };
    class WelcomeTwo{
        use messages;
    }

    $obj1 = new WelcomeOne();
    $obj1->message1();
    echo "<br>";
    echo "<br>";
    echo "<br>";

    $obj2 = new WelcomeTwo();
    $obj2->message1();
    $obj2->message2();
    $obj2->message3();


    ?>
</body>
</html>