<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Abstraction - trait for the date stamp
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
