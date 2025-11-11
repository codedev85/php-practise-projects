<?php

class Account {

    protected string $accountNumber;
    protected float $balance;


    public function __construct($accountNumber , $initialBalance=0)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = $initialBalance;
    }

    public function getBalance(){
        echo "Balance: " . $this->balance;
    }

    public function deposit($amount){
        echo   $this->balance + $amount;
    }

    public function withdrawal($amount){

        if($amount <= 0){
            echo "Invalid amount";
            return;
        }

        if($this->balance < $amount){
            echo "Insufficient funds";
            return;
        }

      echo   $this->balance - $amount;
    }
}


$account = new Account('09173773738383833',1000);

$account->withdrawal(100);