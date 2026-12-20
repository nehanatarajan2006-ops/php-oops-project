<?php
 
abstract class BankAccount
{
    protected $balance = 0;
 
    abstract public function calculateInterest();
 
    public function getBalance()
    {
        return $this->balance;
   