<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Abstraction - Markdown format
declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    // The title as a heading, then the first two lines of the table
    protected function formatHeader(array $columns): string
    {
        $dashes = array_fill(0, count($columns), '---');
        return "# {$this->title}\n\n" . $this->formatRow($columns) . $this->formatRow($dashes);
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
