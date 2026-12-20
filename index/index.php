<?php
 
// Load files
require_once 'Interfaces/BankInterface.php';
require_once 'Interfaces/PaymentInterface.php';
 
require_once 'Abstracts/BankAccount.php';
 
require_once 'Classes/SavingsAccount.php';
require_once 'Classes/UPI.php';
require_once 'Classes/CreditCard.php';
 
// Encapsulation + Abstraction
$account = new SavingsAccount("Suresh", 10000);
 
echo "<h3>Bank Account</h3>";
 
echo "Account Holder: " . $account->getAccountHolder() . "<br>";
 
$account->deposit(5000);
 
echo "Balance: " . $account->getBalance() . "<br>";
 
echo "Interest: " . $account->calculateInterest() . "<br>";
 
// Polymorphism
echo "<h3>Payment Processing</h3>";
 
function processPayment(PaymentInterface $payment, $amount)
{
    $payment->pay($amount);
}
 
processPayment(new UPI(), 2000);
 
processPayment(new CreditCard(), 3000);
 
?>