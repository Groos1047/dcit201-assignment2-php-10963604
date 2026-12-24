<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism - checkout function
declare(strict_types=1);

// Works with any PaymentMethod and never checks which class it was given
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    return sprintf(
        'GHS %.2f by %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
