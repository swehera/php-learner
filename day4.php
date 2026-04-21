<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 4</title>
</head>
<body>
    <?php
    // most common built in function in php 
    echo date("Y-m-d"); // Output: 2026-04-20 (example)
    echo "</br>";

    // 🔥 1. String Functions (খুব বেশি ব্যবহৃত) start
    // ✅ strlen() → string এর length
    echo strlen("Lutfor");
    echo "</br>";

    // ✅ strtolower() / strtoupper()
    echo strtolower("LUTFOR RAHMAN HIRA");
    echo "</br>";
    echo strtoupper("lutfor rahman hira");
    echo "</br>";
    
    // ✅ str_replace() → replace করা 
    echo str_replace("world", "PHP", "Hello world");
    echo "</br>";

    // ✅ strpos() → position খুঁজে বের করা
    echo strpos("Lutfor Rahman Hira", "t"); // index
    echo "</br>";
    // 🔥 1. String Functions (খুব বেশি ব্যবহৃত) end

    // 🔥 2. Array Functions start
    // ✅ count() → element সংখ্যা
    $arr = [1,2,3];
    echo count($arr); // 3
    echo "</br>";

    // ✅ array_push() → value add করা 
    $arr = ["apple"];
    array_push($arr, "banana");
    print_r($arr);
    echo "</br>";

    // ✅ array_merge() → array join
    $a = [1, 2];
    $b = [3,4];
    $c = array_merge($a, $b);
    print_r($c);
    echo "</br>";
    // 🔥 2. Array Functions end


    // 🔥 3. Math Functions start 
    // ✅ abs() → absolute value 
    echo abs(-5); // 5
    echo "</br>";
    // ✅ round() → rounding
    echo round(4.6);
    echo "</br>"; // 5
    echo "</br>";


    // function  with parameter
    function checkEligibility($age){
        if($age > 18){
            echo "Eligible";
        } else{
            echo "Not Eligible";
        }
    }


    checkEligibility(15);

 

    ?>
</body>
</html>