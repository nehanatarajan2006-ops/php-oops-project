<?php
 
require_once __DIR__ . '/../Interfaces/PaymentInterface.php';
 
class CreditCard implements PaymentInterface
{
    public function pay($amount)
    {
        echo "Credit Card Payment: Rs. $amount <br>";
    }
}