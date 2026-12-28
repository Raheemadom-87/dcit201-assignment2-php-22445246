<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 3

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

$paymentMethods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4532-0151-1283-0366'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

echo "CHECKOUT RECEIPTS" . PHP_EOL;
foreach ($paymentMethods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo PHP_EOL . sprintf("Total of all fees: GHS %.2f", $totalFees) . PHP_EOL;

echo PHP_EOL . "VALIDATION TEST" . PHP_EOL;
try {
    $invalidMomo = new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected invalid Mobile Money: " . $e->getMessage() . PHP_EOL;
}
