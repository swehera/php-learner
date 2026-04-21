<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>day 06</title>
</head>
<body>
    <?php
    /*
    🔹 PHP-তে Function Basic Return Type কী?
        Return Type হলো এমন একটা rule যেখানে 
        তুমি বলে দাও function শেষ হলে কোন type-এর
        data return করবে।
    👉 সহজভাবে:
        Return Type = function কী type-এর value return করবে সেটা define করা
    */
        function add($a, $b):int {
            return $a + $b;
        }

        echo add(5, 10); //15
        echo "<br>";
        echo phpversion();
        echo "<br>";
        echo "<br>";

        /*
        🔹 1. Arrow Function কী?
        Arrow Function হলো PHP 7.4+ এ আসা ছোট/short syntax function, যেটা এক লাইনে লেখা যায়।
    👉 সহজভাবে:
        Arrow function = ছোট anonymous function
        (short form)
        */
        $add = fn($a, $b) => $a + $b;
        echo $add(65, 45);
        echo "<br>";
        echo "<br>";
        /*
        🔹 2. Callback Function কী?
        Callback Function হলো এমন
        function যেটা অন্য function-এর
        ভিতরে argument হিসেবে পাঠানো হয়।
        👉 সহজভাবে:
        Callback = function কে অন্য function-এ
        পাঠানো
        */
        function greet($name){
            return "Hello $name";
        }
        function bye($name){
            return "Good bye, $name";
        }
        function show($callback){
            echo $callback("Hira" . "<br>");
        }

        show("greet");
        show("bye");

        echo "<br>";
        echo "<br>";

        /*
        🔹 3. Recursive Function কী?
        Recursive Function হলো এমন function 
        যেটা নিজেই নিজেকে call করে।
        👉 সহজভাবে:
        Recursive = function নিজের ভিতর আবার 
        নিজেকে call করে
        */
        function factorial($n){
            if($n <= 1){
                return $n;
            }
            return $n * factorial($n - 1);
        }
        echo factorial(5);
        /*
        🔥 কিভাবে কাজ করে?
            factorial(5)
            = 5 * factorial(4)
            = 5 * 4 * factorial(3)
            = 5 * 4 * 3 * factorial(2)
            = 5 * 4 * 3 * 2 * 1
            = 120

        */
            echo "<br>";
        echo "<br>";


        

            $cars = array("Volvo", "BMW", "Toyota");
var_dump($cars);
        
    ?>
</body>
</html>