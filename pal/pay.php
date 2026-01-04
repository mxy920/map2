<?php

require 'app/start.php';

use PayPal\Api\Payment;
use PayPal\Api\PaymentExecution;

print_r('<pre />');


   print_r($_GET);
print_r('<br />----------11----------<br />');
   print_r($_POST);
print_r('<br />-----------222---------<br />');


if(!isset($_GET['success'], $_GET['paymentId'], $_GET['PayerID'])){
    die();
}

if((bool)$_GET['success']=== 'false'){

    echo 'Transaction cancelled!';
    die();
}

$paymentID = $_GET['paymentId'];
$payerId = $_GET['PayerID'];

$payment = Payment::get($paymentID, $paypal);


$execute = new PaymentExecution();
$execute->setPayerId($payerId);

try{
    $result = $payment->execute($execute, $paypal);
    // print_r($result);
}catch(Exception $e){
    die($e);
}
echo '支付成功！感谢支持!';