<!DOCTYPE html>
<html>
<head>
    <title>Christmas Calendar</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h1>Santa Clause's Favorites</h1>
    <?php
  
    $day = 3;

    switch ($day) {
        case 1:
            echo "Today is Monday";
            break;
        case 2:
            echo "Today is Tuesday";
            break;
        case 3:
            echo "Today is Wednesday";
            break;
        case 4:
            echo "Today is Thursday";
            break;
        case 5:
            echo "Today is Friday";
            break;
        case 6:
            echo "Today is Saturday";
            break;
        case 7:
            echo "Today is Sunday";
            break;
        default:
            echo "Invalid day number";
            break;
    }
    ?>
</body>
</html>

