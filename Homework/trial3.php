<?php


function calculateAverage ($marks){
    $count = count($marks);
    $total = array_sum($marks);
    
    return  $total/$count;


}
$marks = [80, 99, 94, 77];
echo calculateAverage($marks);




?>