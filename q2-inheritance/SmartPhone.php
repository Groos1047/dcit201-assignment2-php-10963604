<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 2: Inheritance - SmartPhone
declare(strict_types=1);

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    // Adds the storage to the ElectronicItem summary
    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}
