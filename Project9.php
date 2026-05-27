<?php
      $C = 75;
      function sum( int $C, ) {
            return ($C * 9/5)+ 32;
      }
      echo sum($C) . " °F";

      echo "<br>";
      $classifytemp = $C;
         if ($classifytemp <= 0) {
           echo "Freezing";
         } elseif ($classifytemp <= 25) {
           echo "Cold";
         } elseif ($classifytemp <=50) {
           echo "Mid";
         } elseif ($classifytemp <=75) {
           echo "Warm";
         } else {
        echo "Hot";
         } 
    ?>
</body>
</html>