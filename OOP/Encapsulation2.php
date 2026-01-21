<?php
 class BankAccount {
    private $accountNumber;
    private $balance;

    public function __construct($accountNumber , $Initialbalance = 0)
    { 
        $this -> accountNumber = $accountNumber;
        $this -> setBalance($Initialbalance);   
      }
    public function getAccountNumber(){
        return $this->accountNumber;
    }
    public function getbalance(){
        return $this -> balance;
    }
    private function setbalance($amount){
          if ($amount < 0) {
            echo "Balance cannot be negative.";
        }
        $this->balance = $amount;
    }
    

    }

 

?>