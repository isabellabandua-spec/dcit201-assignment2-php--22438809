<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 3: Polymorphism (Checkout Payment Methods) - PaymentMethod interface
 */

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
