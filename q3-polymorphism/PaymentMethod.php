<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism - interface for all payment methods
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
