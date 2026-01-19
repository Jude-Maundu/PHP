<?php
$students =[
[
    "Name" => "Alice",
    "Course" => "Computer Science",
    "Marks" => 82
],

[
    "Name" => "Brian",
    "Course" => "Information Technology",
    "Marks" =>76
],
[
    "Name" => "Cyntia",
    "Course" => "Software engneering",
    "Marks" => 91
]

];

foreach($students as $student){
     echo "Name:" . $student["Name"] . "<br>";
     echo "Course:" . $student["Course"] . "<br>";
     echo "Marks:" . $student["Marks"] . "<br>";
    
    
}



?>