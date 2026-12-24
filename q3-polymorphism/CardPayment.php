<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism - CardPayment
declare(strict_types=1);

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    // Shows only the last 4 digits of the card
    public function getName(): string
    {
        return 'Card ending in ' . substr($this->cardNumber, -4);
    }

    // 2.5% fee
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
