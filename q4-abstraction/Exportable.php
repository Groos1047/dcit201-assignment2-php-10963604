<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Abstraction (Report Exporters) - interface
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
