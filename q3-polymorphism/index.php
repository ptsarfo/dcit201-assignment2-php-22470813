<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 3: Polymorphism - index
 */

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return "GHS " . number_format($amount, 2) . " via " . $method->getName()
         . " | fee GHS " . number_format($fee,2) . " | total GHS " . number_format($total,2);
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111222233334444"),       
    new CashPayment(),
    new BankTransfer("GCB Bank"),    
];

$totalFees = 0.0;
foreach ($payments as $method) {
    echo checkout($method, 200.0) . "\n";
    $totalFees += $method->getFee(200.0); 
}
echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: " . $e->getMessage() . "\n";
}