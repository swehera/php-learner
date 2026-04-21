<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day 3</title>
</head>
<body>
    <?php
    $t = date("H");
    if ($t < "10") {
    echo "Have a good morning!";
    } elseif ($t < "20") {
    echo "Have a good day!";
    } else {
    echo "Have a good night!";
    }

    echo "</br>";

    // short hand technique
    $a = 5;
    $b = 10;
    if($a < 10) $b = $a;
    echo $b;

    echo "</br>";

    // short hand technique
    $x = 13;
    $y = $x < 10 ? "Hello" : "Good Bye";

    echo $y;

    echo "</br>";

    
    
    // Nested if
    $a = 13;
    if($a > 10){
        echo "Avobe 10";
        if($a > 20){
            echo " and also above 20";
        }else{
            echo " but not above 20";
        }
    }
    echo "</br>";


    // switch Statement
    $favcolor = "red";
    switch ($favcolor) {
        case 'red':
            echo " Your favorite color is red";
            break;
        case 'blue':
            echo " Your favorite color is blue";
            break;
        default:
            echo " Your favorite color is neither red or blue";
            break;
    }

    echo "</br>";

    // switch statement Combining Cases
    $d = 3;

    switch ($d) {
        case 1:
        case 2:
        case 3:
        case 4:
        case 5:  
        echo "The week feels so long!";
        break;
        case 6:
        case 0:
        echo "Weekends are best!";
        break;
    default:
        echo "Something went wrong";
}

// day 3 done 
// youtube link: https://www.youtube.com/watch?v=1BSWg5pql70&t=46s

    ?>
</body>
</html>