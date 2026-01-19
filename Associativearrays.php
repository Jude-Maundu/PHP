<?php
// theser are arrays with key value pairs
$student = [
"name" => "alice",
"course" => "ICT",
"age" => 21
];

$marks = array (
    "Math" => 80,
    "English" => 75,
    "Science" => 90  
);


// echo $marks["Math"];
 $marks ["English"] = 85;


 foreach ($marks as $subject => $score){
    echo "$subject: $score<br>";
 }

?>