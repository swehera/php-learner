<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 11</title>
</head>
<body>
    <?php
    $fruits = ["apple", "banana"];
    // 🔹 Add (নতুন element যোগ করা) 
    $fruits[] = "mango"; // add at end
    foreach($fruits as $f){
        echo $f . "<br>";
    }
    echo "<br>";
    echo "<br>";
    // 🔹 Remove (element delete করা) 
    unset($fruits[1]); 
    foreach($fruits as $f){
        echo $f . "<br>";
    }
    echo "<br>";
    echo "<br>";

    // ✅ array_pop() → last element remove
    array_pop($fruits);
    foreach($fruits as $f){
        echo $f . "<br>";
    }
    echo "<br>";
    echo "<br>";
    ?>
</body>
</html>