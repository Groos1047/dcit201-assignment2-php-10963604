<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 2: Inheritance - FoodItem
declare(strict_types=1);

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate // Y-m-d, for example 2027-03-31
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Y-m-d dates are in the right order when compared as text
    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}
