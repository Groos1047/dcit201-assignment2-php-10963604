<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism - BankTransfer
declare(strict_types=1);

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    // Flat fee: the same for any amount
    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
