<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 3: Polymorphism (Checkout Payment Methods) - checkout() function
 */

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount GHS %s, paid by %s, fee GHS %s, total GHS %s',
        number_format($amount, 2),
        $method->getName(),
        number_format($fee, 2),
        number_format($total, 2),
    );
}
