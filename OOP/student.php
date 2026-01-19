<?php
class Student {
    public $name;
    public $course;
    public $marks;

    public function displayStudent(){
// $this => refers to the current object inside a class
// -> => used to access properties and methods of an object

echo "Name: " . $this->name . "<br>";
echo "Course: " . $this->course . "<br>";
echo "Marks: " . $this->marks . "<br>";

    }
}
//  creating student objects
$student1 = new Student();
$student1->name = "Alice";
$student1->course = "ICT";
$student1->marks = 85;

$student1 ->displayStudent();
?>