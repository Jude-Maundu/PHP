<?php
class Vehicle {
    protected $brand;

    public function __construct($brand) {
        $this->brand = $brand;
    }

    public function start() {
        echo "Vehicle ($this->brand) starting...<br>";
    }
}

class Car extends Vehicle {
    public $model;



    
    public function __construct($brand, $model) {
        parent::__construct($brand);
        $this->model = $model;
    }




    public function start() {
        echo "Car ($this->brand) model ($this->model) is starting  ...<br>";
    }

    public function displayInfo() {
        echo "Brand: ($this->brand), Model: ($this->model)<br>";
    }
}


$car1 = new Car("Toyota", "Supra");

$car1->start();
// $car1->displayInfo();


?>
