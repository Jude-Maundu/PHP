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
         echo "Name: " . $student["Name"] . "<br>";
     echo "Course 1: " . $student["Course 1"] . "<br>";
     echo "Course 2: " . $student["Course 2"] . "<br>";
     echo "Marks 1:  " . $student["Marks 1"] . "<br>";
     echo "Marks 2:  " . $student["Marks 2"] . "<br><br>";

     }





?>
