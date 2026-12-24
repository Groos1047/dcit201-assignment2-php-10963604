<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Test program for the report exporters
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10234567', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10345678', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10456789', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-24');
$markdown = new MarkdownExporter('Lab 1 Scores', '2026-12-24');

echo "--- CSV ---\n" . $csv->export($rows);
echo "\n--- Markdown ---\n" . $markdown->export($rows);

echo "\n--- Saved files ---\n";
echo saveReport($csv, $rows, 'lab1-scores') . "\n";
echo saveReport($markdown, $rows, 'lab1-scores') . "\n";

echo "\n--- Abstract class ---\n";
try {
    new ReportExporter('Lab 1 Scores', '2026-12-24');
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
