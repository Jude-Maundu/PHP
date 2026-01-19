<?php
$students =[
    [
        "Name" => "Jude Maundu",
        "Course 1" => "Software Development", 
        "Course 2" => "Database Management",
        "Marks 1" => 85,
        "Marks 2" => 78
    ],
     [
        "Name" => "Allan Ochieng",
        "Course 1" => "Software Development", 
        "Course 2" => "Database Management",
        "Marks 1" => 55,
        "Marks 2" => 98
    ]
     ];

foreach($students as $student){
    foreach($student as $key => $value){
        echo $key . ": " . $value . "<br>";
    }
    echo "<br>";
}




?>