<?php
class Person{
    protected $name;

    public function __construct($name)
    {
        $this->name =$name;
    }
    public function getName() {
        return $this->name;
    }
}
class Student extends Person{
    public $course;
    public $marks;

    public function __construct($name,$course,$marks)
    {
        parent::__construct($name);
        $this-> course =$course;
        $this-> marks =$marks;
    }
    public function display(){
        echo "Name: ." .$this->name;
        echo "Course: .".$this -> course;
        echo "Marks: .".$this -> marks;
    }

}

$student1 = new Student("Jude","IT",100);
//echo $student1 ->name;
$student1 -> display();



 

?> 