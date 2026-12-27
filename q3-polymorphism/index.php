<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 3: Polymorphism (Checkout Payment Methods) - test program
 * Run:        php index.php
 */

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

echo "Question 3: Polymorphism\n\n";

$amount = 200.00;

/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 3456'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "Checkout for GHS " . number_format($amount, 2) . "\n";
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nNetwork enum\n";
foreach (Network::cases() as $network) {
    echo "{$network->name}: {$network->value}\n";
}
echo "Network::from('Telecel'): " . Network::from('Telecel')->name . "\n";
echo "Network::tryFrom('Vodafone'): " . var_export(Network::tryFrom('Vodafone'), true) . "\n";

echo "\nInvalid input\n";
foreach (['024123456', '2441234567', '02412345ab'] as $badPhone) {
    try {
        new MobileMoney(Network::Telecel, $badPhone);
    } catch (InvalidArgumentException $e) {
        echo "Rejected: {$e->getMessage()}\n";
    }
}
