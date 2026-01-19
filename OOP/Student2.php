<?php
 class Student{
    public $name;
    public $course;
    public $marks ;

    public function __construct($name, $course, $marks){
        $this->name = $name;
        $this->course = $course;
        $this->marks = $marks;
    }
    public function calculateAverage(){
        $total = array_sum($this->marks);
        $count = count($this->marks);
        return $total / $count;
    }

    public function displayGrade(){
        $average = $this->calculateAverage();
        if ($average >= 80){
            echo "Grade: A";
        }
        elseif ($average >= 60){
            echo "Grade: B";
        }
        elseif( $average >= 40){
            echo "Grade: C";
        }
        elseif($average < 40){
            echo "Grade: FAIL";
        }
    }

    public function displayStudent(){
        echo "Name: " . $this->name . "<br>";
        echo "Course: " . $this->course . "<br>";
        echo "Marks: " . implode(", ", $this->marks) . "<br>";
        
    }

 }

 $students =[
    new Student("Jude Maundu", "Software Development", [30,90,57,34,50]),
    new Student("Allan Ochieng", "Database Management",[43,50,67,84,90]),
    new Student("Mary Wanjiku", "Web Development", [30,96,87,74,90])

 ];
foreach($students as $student){
    $student->displayStudent();
    $student->displayGrade();
    echo "<hr>";
}
?>
