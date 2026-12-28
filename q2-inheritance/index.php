<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 2

require_once __DIR__ . '/Product.php';

$today = '2026-12-27';

// We first create instances
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$milk = new FoodItem('Evaporated Milk', 18.50, 'FD-002', '2026-11-01');
$laptop = new ElectronicItem('HP ProBook', 6500.00, 'EL-101', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 4800.00, 'SP-201', 24, 128);

// We ten print initial summaries
echo "PRODUCT SUMMARIES" . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL . PHP_EOL;

// We now check expiry status
echo "EXPIRY CHECK ($today)" . PHP_EOL;
echo "Jasmine Rice expired? " . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo "Evaporated Milk expired? " . ($milk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL . PHP_EOL;

// We now apply discount to the phone and print again
echo "DISCOUNT TEST" . PHP_EOL;

$phone->applyDiscount(10); // 10% discount

echo "After 10% discount: " . $phone->getSummary() . PHP_EOL . PHP_EOL;

// We finally verify inheritance hierarchy
echo "INHERITANCE CHECK" . PHP_EOL;

echo 'Is $phone an instance of Product? '
    . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;

echo 'Direct parent of SmartPhone: '
    . get_parent_class($phone) . PHP_EOL;

echo 'Parent of ElectronicItem: '
    . get_parent_class(ElectronicItem::class) . PHP_EOL;

