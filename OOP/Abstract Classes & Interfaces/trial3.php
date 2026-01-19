<?php

abstract class Payment {
    abstract public function pay($amount);

    public function makePayment($amount) {
        $this->pay($amount);
    }
}

class Mpesa extends Payment {
    public function pay($amount) {
        echo "Paid Ksh $amount via Mpesa<br>";
    }
}

class BankTransfer extends Payment {
    public function pay($amount) {
        echo "Paid Ksh $amount via Bank Transfer<br>";
    }
}

// Objects
$mpesa = new Mpesa();
$mpesa->makePayment(100);

$bank = new BankTransfer();
$bank->makePayment(100);

?>
