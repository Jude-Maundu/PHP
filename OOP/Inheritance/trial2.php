<?php
class Employee{
    protected $name;
    protected $salary;

    public function __construct($name)
    {
            $this -> name =$name;
    }

    public function work(){
        echo "Employee working ....";
    }

    public function getName(){
        return $this->name;
    }
}
class Manager extends Employee{
    public $department;

    public function __construct($name,$department)
    {
      parent :: __construct($name);
        $this->department =$department;
    }

    public function work(){
        echo "Manager managing the team....";
    }
    
}
$manager1 = new Manager("John","IT");

echo $manager1->getName();
echo " ";
echo $manager1 -> department;
echo " ";
echo $manager1 -> work();



?>