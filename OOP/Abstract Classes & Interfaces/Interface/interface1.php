<?php
    interface PaymentInterface{
        public function pay($amount);

    }
    class Mpesa implements PaymentInterface{
        public function pay($amount){
            return "Paid KES $amount via Mpesa<br>";
        }
    }
    $Mpesa = new Mpesa();
    echo $Mpesa->pay(150);
        

?>