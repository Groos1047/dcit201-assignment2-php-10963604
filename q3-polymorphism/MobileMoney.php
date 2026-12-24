<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism - MobileMoney
declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // 0 followed by 9 more digits makes 10 digits
        if (!preg_match('/^0\d{9}$/D', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0');
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    // 1% fee
    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
