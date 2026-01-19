<?php
class Person {
    public $name;

   public function __construct($name)
   {
    $this->name = $name;
   }
 
}
class Student extends Person{
    public $course;

    public function __construct($name, $course)
    {
        parent::__construct($name);
        $this->course = $course;
    }
    public function study(){
        echo "studying ...........";
    }
   
} 
// class Teacher extends Person{
//     public $subject; 
// }
$student1 = new Student("Alice", "ICT");
echo $student1 ->name;
echo " ";
echo $student1 -> study();


?>