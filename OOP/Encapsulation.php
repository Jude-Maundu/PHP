<?php
class BankAccount {
    private $accountNumber;
    private $balance;

    // Constructor
    public function __construct($accountNumber, $initialBalance = 0) {
        $this->accountNumber = $accountNumber;
        $this->setBalance($initialBalance); // use setter for validation
    }

    // Getter for account number
    public function getAccountNumber() {
        return $this->accountNumber;
    }

    // Getter for balance
    public function getBalance() {
        return $this->balance;
    }

    // Setter for balance (private to prevent unsafe changes)
    private function setBalance($amount) {
        if ($amount < 0) {
            throw new Exception("Balance cannot be negative.");
        }
        $this->balance = $amount;
    }

    // Deposit method (public, uses setter indirectly)
    public function deposit($amount) {
        if ($amount > 0) {
            $this->setBalance($this->balance + $amount);
            echo "Deposited: $" . $amount . "<br>";
        } else {
            echo "Deposit amount must be positive.<br>";
        }
    }

    // Withdraw method (public, uses setter indirectly)
    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->setBalance($this->balance - $amount);
            echo "Withdrew: $" . $amount . "<br>";
        } else {
            echo "Invalid withdrawal amount.<br>";
        }
    }
}

// Example usage
$account = new BankAccount("ACC123", 500);
echo "Account: " . $account->getAccountNumber() . "<br>";
echo "Balance: $" . $account->getBalance() . "<br>";

$account->deposit(200);
$account->withdraw(100);

echo "Final Balance: $" . $account->getBalance() . "<br>";
?>
