<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>This is text written in PHP</p>
    <?php
    $score = 80;
        //Here we are using if-else statement to determine the grade based on the score 
        /*if ($score >=90) {
            echo "Grade A";
        } elseif ($score >=80) {
           echo "Grade B";
        } elseif ($score <=50) { 
            echo "Grade C";
        }
        */
        if ($score >=90) {
            echo "Grade A";
        } elseif ($score >=80) {
           echo "Grade B";
        } elseif ($score <=50) { 
            echo "Grade C";
        }

    $role = "admin";
     switch ($role) {
        case "user":
            echo "Standard Access";
            break;
        case 'admin':
            echo "Full Access";
            break;
            default:
            echo "No Access";
            break;
     }

     $access = ($role == "admin") ? "Granted" : "Denied";
     echo $access;
     ?>
</body>
</html>