<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 2: Inheritance (Campus Shop Products) - FoodItem class
 */

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must be in Y-m-d format, got \"{$expiryDate}\".");
        }
        $this->expiryDate = $expiryDate;
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function isExpired(string $today): bool
    {
        // Y-m-d strings compare correctly as plain strings.
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}
