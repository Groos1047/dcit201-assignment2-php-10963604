<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 4: Abstraction - abstract class for all exporters
declare(strict_types=1);

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each format must write its own version of these two methods
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    // Starts with an empty line to separate the footer from the data
    protected function formatFooter(int $count): string
    {
        return "\nRecords: $count | " . $this->stamp($this->date) . "\n";
    }

    // final: the order is always header, rows, footer
    final public function export(array $rows): string
    {
        // The keys of the first row are the column names
        $columns = array_keys($rows[0] ?? []);

        $output = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}
