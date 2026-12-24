<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Abstraction - CSV format
declare(strict_types=1);

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
