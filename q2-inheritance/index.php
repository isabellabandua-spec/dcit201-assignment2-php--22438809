<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 2: Inheritance (Campus Shop Products) - test program
 * Run:        php index.php
 */

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27';

echo "Question 2: Inheritance\n\n";

$rice  = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$bread = new FoodItem('Butter Bread', 15.00, 'FD-002', '2026-12-20');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-001', 12);
$phone = new SmartPhone('Tecno Spark 20', 2400.00, 'EL-002', 24, 128);

echo "Summaries\n";
foreach ([$rice, $bread, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\nExpiry checks (today is {$today})\n";
foreach ([$rice, $bread] as $food) {
    echo $food->getSku() . ' expires ' . $food->getExpiryDate() . ': '
        . ($food->isExpired($today) ? 'EXPIRED' : 'not expired') . "\n";
}

echo "\nDiscount\n";
echo "Before: " . $phone->getSummary() . "\n";
$phone->applyDiscount(10);
echo "After 10% off: " . $phone->getSummary() . "\n";
echo "getPrice(): " . number_format($phone->getPrice(), 2) . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Invalid discount rejected: {$e->getMessage()}\n";
}

try {
    new FoodItem('Milk', 10.00, 'FD-003', '27/12/2026');
} catch (InvalidArgumentException $e) {
    echo "Bad expiry date rejected: {$e->getMessage()}\n";
}

echo "\nClass hierarchy\n";
echo '$phone instanceof SmartPhone: ' . var_export($phone instanceof SmartPhone, true) . "\n";
echo '$phone instanceof ElectronicItem: ' . var_export($phone instanceof ElectronicItem, true) . "\n";
echo '$phone instanceof Product: ' . var_export($phone instanceof Product, true) . "\n";
echo '$rice instanceof ElectronicItem: ' . var_export($rice instanceof ElectronicItem, true) . "\n";
echo 'get_parent_class($phone): ' . get_parent_class($phone) . "\n";
echo 'get_parent_class(get_parent_class($phone)): ' . get_parent_class(get_parent_class($phone)) . "\n";
echo 'Class and parents: ' . implode(', ', [get_class($phone), ...array_values(class_parents($phone))]) . "\n";

echo "\nVisibility\n";
echo $phone->describeAccess() . "\n";
try {
    echo $phone->tryToReadSku();
} catch (ErrorException $e) {
    echo "Inside SmartPhone, \$this->sku fails: {$e->getMessage()}\n";
}
echo "Use getSku() instead: " . $phone->getSku() . "\n";
