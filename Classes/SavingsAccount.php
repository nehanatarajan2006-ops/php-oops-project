<?php
 
require_once __DIR__ . '/../Abstracts/BankAccount.php';
 
class SavingsAccount extends BankAccount
{
    private $accountHolder;
 
    public function __construct($name, $balance)
    {
        $this->accountHolder = $name;
        $this->balance = $balance;
    }
 
    public function deposit($amount)
    {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }
 
    public function getAccountHolder()
    {
        return $this->accountHolder;
    }
 
    public function calculateInterest()
    {
        return $this->balance * 0.05;
    }
}