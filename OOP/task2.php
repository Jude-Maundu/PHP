<?php
class Student {
    private $name;
    private $course;
    private $marks = [];

    public function __construct($name, $course, $marks) {
        $this->name = $name;
        $this->course = $course;
        $this->marks = $marks;
    }

    public function getAverage() {
        return array_sum($this->marks) / count($this->marks);
    }

   
    public function getGrade() {
        $average = $this->getAverage();

        if ($average >= 80) {
            return "A";
        } elseif ($average >= 60) {
            return "B";
        } elseif ($average >= 40) {
            return "C";
        } else {
            return "FAIL";
        }
    }

    public function displayStudent() {
        echo "Name: " . $this->name . "<br>";
        echo "Course: " . $this->course . "<br>";
        echo "Marks: " . implode(", ", $this->marks) . "<br>";
        echo "Grade: " . $this->getGrade() . "<br>";
    }
}


$students = [
    new Student("Jude Maundu", "Software Development", [90, 90, 97, 94, 90]),
    new Student("Allan Ochieng", "Database Management", [43, 50, 67, 84, 90]),
    new Student("Mary Wanjiku", "Web Development", [30, 96, 87, 74, 90])
];


foreach ($students as $student) {
    $student->displayStudent();
    echo "<hr>";
}
?>
