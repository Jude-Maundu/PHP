<?php
abstract class person {
    protected $name ;
    public function __construct($name)
    {
        $this->name =$name;
    }
    abstract public function getRole();

    public function introduce(){
        echo "My name is ($this->name)";
    }
}
class Teacher extends person{
   
    public function getRole()
    {
        echo "My name is $this->name.<br> Role: Teacher";
    }


}
class Learner extends person{
   
    public function getRole()
    {
        echo "My name is $this->name.<br> Role: Learner";
    }

} 

$Teacher1 = new Teacher("Mary");
echo "<br>";
$Teacher1 -> getRole();

echo "<hr>";

$Learner1 = new Learner("Jude");
echo "<br>";
$Learner1 -> getRole();

?>