<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL . PHP_EOL;

        $header .= "| " . implode(' | ', $columns) . " |" . PHP_EOL;

        $header .= "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', $row) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}