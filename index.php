    <?php 
    $name = "Daniel Oluwafemi";
    $test = $name;
    $greeting = "Hello";
    $user = 'Alice';

    echo $greeting . ", &nbsp" .  $user . "!";
    echo "Hello, $user! <br>";
    
    echo 'Hello, $user!';
    var_dump(5 === 5) ;
    
    $score = 75;
    if ($score >=90) {
        echo "Grade A";
    } elseif ($score >= 80) {
        echo "Grade B";
    } else {
        echo "Grade C";
    }
    $grade = ($score >= 80)? "Passed" : "Failed";
    echo $grade;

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
      for ($i = 1; $i  <=3; $i++) {
        echo "Iteration" . $i . "\n";
      }

      $fruits = ['apple', 'banana', 'cherry'];
      foreach ($fruits as $fruit ) {
        if ($fruit == 'banana') {
            continue;
        }
        echo "I love $fruit pie. \n";
      }
      $colors = ['red', 'yellow', 'blue'];
      $colors[] = 'green';
      print_r ($colors);

      $person = [
        'first' => 'apples',
        'second' => 'pears',
        'third' => 'oranges'
      ];
      echo $person['third'];


    ?>
    <p>Hi! My name is <?php echo $test; ?>, and I'm learning PHP!</p>

</body>
</html>