<?php

$marks = [
    80,
    99,
    94,
    77
];

for($i=0; $i < count($marks); $i++){
      echo $marks[$i] . "<br>";
}

$average = array_sum($marks) / count($marks);
echo "Average Marks: " . $average . "<br>";

?>
