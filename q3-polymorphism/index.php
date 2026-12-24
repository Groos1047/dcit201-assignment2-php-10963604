<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Test program for the payment methods
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200;
$totalFees = 0;

echo "--- Checkout for GHS 200 ---\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
printf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n--- Invalid mobile money number ---\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
