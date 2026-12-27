<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 3: Polymorphism (Checkout Payment Methods) - MobileMoney class
 */

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    private const FEE_RATE = 0.01;

    public function __construct(private Network $network, private string $phone)
    {
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0, got \"{$phone}\".");
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}
