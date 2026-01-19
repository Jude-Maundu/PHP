<?php
$students = [
    [
        "name" => "Jude Maundu",
        "courses" => ["Software Development", "Database Management", "Web Development"],
        "marks" => [85, 78, 90]
    ],
    [
        "name" => "Allan Ochieng",
        "courses" => ["Software Development", "Database Management", "Web Development"],
        "marks" => [55, 98, 67]
    ],
    [
        "name" => "Mary Wanjiku",
        "courses" => ["Software Development", "Database Management", "Web Development"],
        "marks" => [75, 88, 92]
    ]
];

foreach ($students as $student) {
    echo "Name: " . $student["name"] . "<br>";

    for ($i = 0; $i < count($student["courses"]); $i++) {
        echo "Course " . ($i + 1) . ": " . $student["courses"][$i] . "<br>";
        echo "Marks: " . $student["marks"][$i] . "<br>";
    }

    echo "<br>";
}
?>
