<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 3: Polymorphism (Checkout Payment Methods) - mobile networks
declare(strict_types=1);

// Backed enum: only these three networks are allowed
enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
