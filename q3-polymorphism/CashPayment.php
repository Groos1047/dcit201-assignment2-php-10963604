<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism - CashPayment
declare(strict_types=1);

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    // No fee
    public function getFee(float $amount): float
    {
        return 0;
    }
}
