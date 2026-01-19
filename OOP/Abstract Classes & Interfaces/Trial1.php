<?php
 abstract class Applience{
    abstract public function turnOn();
    public function brand(){
        echo "Generic brand";
    }
 }
 class TV extends Applience{
    public function turnOn(){
        echo "TV is now on";
    }

 }
 class Fridge extends Applience{
    public function turnOn(){
        echo "Fridge is now on";
    }

 }
    $tv = new TV();
    $tv->turnOn();
    echo "<br>";
    $fridge = new Fridge();
    $fridge->turnOn();

?>