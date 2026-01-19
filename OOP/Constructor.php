<?php
class Student {
    public $name;
    public $course;

    public function __construct($name, $course){
        $this->name = $name;
        $this->course = $course;
    }

    public function displayinfo(){
        echo "Name: " . $this->name . "<br>";
        echo "Course: " . $this->course . "<br>";
    }
 }
// $student1 = new Student("Alice", "ICT");
// $student1->displayinfo();
// echo "<hr>";
// $student2 = new Student("Me", "Software Development");
// $student2->displayinfo();
// echo "<hr>";
// $student3 = new Student("Brian", "Data analytics");
// $student3->displayinfo();

$students =[
    new Student("Alice", "ICT"),
    new Student("Me", "Software Development"),
    new Student("Brian", "Data analytics")
];
foreach($students as $student){
    $student->displayinfo();
    echo "<hr>";
}

?>