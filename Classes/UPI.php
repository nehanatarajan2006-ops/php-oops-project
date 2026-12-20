 <?php
 
require_once __DIR__ . '/../Interfaces/PaymentInterface.php';
 
class UPI implements PaymentInterface
{
    public function pay($amount)
    {
        echo "UPI Payment: Rs. $amount <br>";
    }
}