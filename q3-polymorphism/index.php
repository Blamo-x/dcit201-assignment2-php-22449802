<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("Campus Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "CHECKOUT TESTS\n";

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n", $totalFees);

echo "\nINVALID PHONE TEST\n";

try {
    new MobileMoney(Network::Telecel, "1241234567");
    echo "FAIL: Invalid number accepted.\n";
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}