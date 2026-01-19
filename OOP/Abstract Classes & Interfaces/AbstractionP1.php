<?php
abstract class Shape {
    abstract public function area($value);
}
class Square extends Shape{
    public function area($value){
        return $value * $value;
    }
}
class Circle extends Shape{
    public function area($value){
        return pi() * $value * $value;
    }
}

$square = new Square();
echo "Square Area is ". $square->area(7) . "<br>";
$circle = new Circle();
echo  "Circle Area is ". $circle->area(7) . "<br>";


?>