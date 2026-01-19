<?php
$students = [
    "James" => [
        "Python"=> 90,
        "Java" => 89,
        "c++" =>78
    ],
     "Patric" => [
        "Python"=> 90,
        "Java" => 79,
        "c++" =>88
     ],
     "Mary" => [
        "Python"=> 80,
        "Java" => 89,
        "c++" =>98
    ]
     ];

     function calculateAverage($marks) {
        $total = array_sum($marks);
        $count = count($marks);
        return $total / $count;
    }

foreach ($students as $name => $student){
    echo "name: ". $name . "<br>";
    foreach ($student as $course => $marks){
        echo "Course: ". $course . "<br>";
        echo "Marks: ". $marks . "<br>";
    }
    foreach ($student as $marks){
        $average = calculateAverage($student);
        }
        echo "Average Marks: ". $average . "<br>";  
echo "<br>";

}
    




?>


