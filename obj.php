<?php



class BankAccount {
    private string $accountNUmber;
    private float $balance;

    public function __construct($accountNUmber , $initialBalance=0)
    {
        $this->accountNUmber = $accountNUmber;
        $this->balance = $initialBalance;
    }


    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        }

        echo "Deposited ₦" . number_format($amount, 2) . " successfully.\n";
    }

    public function getBalance(){
        return $this->balance;
    }


    public function withdraw($amount) {

        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            echo "Withdrawn ₦" . number_format($amount, 2) . " successfully.\n";
        } else {
            echo "Insufficient funds.\n";
        }
    }
}

$account = new BankAccount("1234567890", 1000);

// Deposit money
$account->deposit(2000);

// Withdraw money
$account->withdraw(10000);

echo "Current Balance: ₦" . number_format($account->getBalance(), 2) . "\n";
