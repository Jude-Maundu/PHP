<?php
    class circle {
        private $radius;


        public function __construct($radius){ 
            $this->radius = $radius;
        }
        public function calculateArea(){
            return 3.142 * $this->radius * $this->radius;
        }
        public function displayArea(){
            echo "Area : " . $this->calculateArea() . "<br>";

        }
       
    }
    $circle1 = new circle(7);
    $circle1->displayArea();


?>