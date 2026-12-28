<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        // Extract column names from the first row
        $columns = array_keys($rows[0]);

        // Generate report header
        $report = $this->formatHeader($columns);

        // Generate report rows
        foreach ($rows as $row) {
            $report .= PHP_EOL . $this->formatRow($row);
        }

        // Generate report footer
        $report .= PHP_EOL . $this->formatFooter(count($rows));

        return $report;
    }
}
