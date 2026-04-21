<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 9</title>
</head>
<body>


    <?php
    /*
    🔹 PHP Associative Array কী?
    Associative Array হলো এমন array 
    যেখানে index হিসেবে সংখ্যা না দিয়ে key (name) 
    ব্যবহার করা হয়।
    👉 সহজভাবে:
    Associative Array = key → value pair
    */
    $student = [
        "name" => "Hira",
        "age" => 22,
        "city" => "Dhaka"
    ];

    echo $student["name"]; // Hira
    echo "<br>";
    echo "<br>";

    // 🔹 Add / Update Value
    $student["name"] = "Lutfa";
    echo $student["name"]; // Hira
    echo "<br>";
    echo "<br>";
    print_r($student);
    echo "<br>";
    echo "<br>";
    foreach($student as $key => $value){
    echo $key . " : " . $value . "<br>";
    };
    echo "<br>";
    echo "<br>";

    // 🔥 Multi-dimensional Associative Array
    $students = [
        [
            "name" => "Hira",
            "age" => 25
        ],
        [
            "name" => "Rahim",
            "age" => 26
        ]
    ];

    echo $students[0]["name"]; // Hira
    echo "<br>";
    echo "<br>";

    foreach($students as $student){
    foreach($student as $key => $value){
        echo $key . " : " . $value . "<br>";
    }
    echo "<br>"; // student আলাদা করার জন্য
    }






    ?>
    
</body>
</html>