<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 2: Inheritance (Campus Shop Products) - SmartPhone class
 */

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageGb}GB storage";
    }

    public function describeAccess(): string
    {
        // $this->name is protected in Product, so a subclass can read it.
        return "Inside SmartPhone, \$this->name = \"{$this->name}\"";
    }

    public function tryToReadSku(): string
    {
        // $sku is private to Product, so SmartPhone cannot see it.
        // PHP reports this as an "Undefined property" warning; turn it into an exception to show it.
        set_error_handler(static function (int $no, string $msg): never {
            throw new ErrorException($msg, 0, $no);
        });
        try {
            return (string) $this->sku;
        } finally {
            restore_error_handler();
        }
    }
}
