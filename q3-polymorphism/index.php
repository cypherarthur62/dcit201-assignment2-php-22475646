<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 3: Polymorphism Testing

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

echo "CAMPUS SHOP PAYMENT CHECKOUT\n";
echo "============================\n\n";

// Creating payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

// Testing polymorphism with GHS 200
$totalFees = 0.0;

foreach ($payments as $payment) {
    $result = checkout($payment, 200.00);

    echo "Payment Method: " . $result["payment_method"] . "\n";
    echo "Amount: GHS " . number_format($result["amount"], 2) . "\n";
    echo "Fee: GHS " . number_format($result["fee"], 2) . "\n";
    echo "Total: GHS " . number_format($result["total"], 2) . "\n\n";

    $totalFees += $result["fee"];
}

echo "TOTAL CHECKOUT FEES\n";
echo "GHS " . number_format($totalFees, 2) . "\n";

// Testing invalid phone number
echo "\nINVALID PHONE NUMBER TEST\n";

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
