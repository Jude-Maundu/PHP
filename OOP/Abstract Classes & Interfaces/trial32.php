<?php

abstract class Payment {
    abstract public function makePayment($amount);
}

class Mpesa extends Payment {
    public function makePayment($amount) {
        echo "Paid Ksh $amount via Mpesa<br>";
    }
}

class BankTransfer extends Payment {
    public function makePayment($amount) {
        echo "Paid Ksh $amount via Bank Transfer<br>";
    }
}

// Polymorphism function
function makePayment(Payment $payment, $amount) {
    $payment->makePayment($amount);
}

// Objects
$mpesa = new Mpesa();
makePayment($mpesa, 100);

$bank = new BankTransfer();
makePayment($bank, 100);

?>
