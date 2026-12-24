<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 2: Inheritance (Campus Shop Products) - parent class
declare(strict_types=1);

class Product
{
    // protected: subclasses can use it. private: only this class can use it
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // final: no subclass can override this method
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    // Written once here and inherited by every subclass
    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * $percent / 100;
    }
}
