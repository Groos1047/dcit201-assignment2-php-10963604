<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Abstraction - function that saves a report
declare(strict_types=1);

function saveReport(Exportable $e, array $rows, string $basename): string
{
    // Create the output folder if there is none
    if (!is_dir(__DIR__ . '/output')) {
        mkdir(__DIR__ . '/output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents(__DIR__ . "/$path", $e->export($rows));
    return $path;
}
