<?php

$numbers =[ 1, 2, 3, 4, 5];

// echo $numbers [0];

for ($i = 0; $i< count($numbers); $i++){
    echo $numbers[$i] . "<br>";

}


foreach ($numbers as $number){
    echo $number . "<br>";
}


?>