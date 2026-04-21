<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>day -5</title>
</head>
<body>
    <?php
    /*
    🔹 PHP-তে Anonymous Function কী?
    Anonymous Function (অনেকে বলে closure) হলো এমন একটি function যার কোনো নাম নেই।
    এটা সাধারণত একটা variable-এর মধ্যে store করা হয় বা সরাসরি কোথাও ব্যবহার করা হয়।
    👉 সহজভাবে:
    Anonymous Function = নাম ছাড়া function
    */

    $greetings = function($name){
        $time = date('H');
        if($time < 10){
            echo "Good Morning " . $name;
            echo "<br>";
        } elseif($time < 20){
            echo "Good day, " . $name;
            echo "<br>";
        } else{
            echo "Good night, " . $name;
           echo "<br>";
        }
    };

    // call that Anonymous Function here
    $greetings("Hira");
           echo "<br>";
           echo "<br>";

           /*
           🔹 PHP-তে Variadic Function কী?
            Variadic Function হলো এমন function 
            যেটা যেকোনো সংখ্যক argument (parameter)
            নিতে পারে।
            👉 সহজভাবে:
            Variadic Function = unlimited parameter
            নেওয়া function
           */

            function showNames(...$names){
                foreach($names as $name){
                    echo $name . "<br>";
                };
            };

            showNames("Hira", "Rahim", "Alex");


    ?>
</body>
</html>