<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

// We write a function to save exported reports
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    // Define output directory
    $outputDir = __DIR__ . '/output';

    // Create directory if it does not exist
    if (!is_dir($outputDir)) {
        if (!mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
            throw new RuntimeException('Could not create output directory.');
        }
    }

    // Generate filename
    $filename = $basename . '.' . $e->getFileExtension();

    // Generate full file path
    $filepath = $outputDir . '/' . $filename;

    // Save report
    if (file_put_contents($filepath, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save report.');
    }

    return $filepath;
}

// Student lab scores
$students = [
    [
        'Student ID' => '10987654',
        'Name' => 'Hafiz',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student ID' => '10876543',
        'Name' => 'Majid',
        'Course' => 'DCIT 201',
        'Score' => 76
    ],
    [
        'Student ID' => '10765432',
        'Name' => 'Mustapha',
        'Course' => 'DCIT 201',
        'Score' => 92
    ]
];

// Create exporter objects
$csvExporter = new CsvExporter(
    'Student Lab Scores',
    '2026-12-27'
);

$markdownExporter = new MarkdownExporter(
    'Student Lab Scores',
    '2026-12-27'
);

// Export CSV
echo "CSV REPORT" . PHP_EOL;

echo $csvExporter->export($students) . PHP_EOL . PHP_EOL;

// Export Markdown
echo "MARKDOWN REPORT" . PHP_EOL;

echo $markdownExporter->export($students) . PHP_EOL . PHP_EOL;

// Save reports
echo "SAVING REPORTS" . PHP_EOL;

$csvPath = saveReport($csvExporter, $students, 'lab_scores');

$markdownPath = saveReport($markdownExporter, $students, 'lab_scores');

echo "CSV saved to: " . $csvPath . PHP_EOL;

echo "Markdown saved to: " . $markdownPath . PHP_EOL;

// Demonstrate abstract class restriction
echo PHP_EOL . "ABSTRACT CLASS TEST" . PHP_EOL;

try {
    $report = new ReportExporter(
        'Test Report',
        '2026-12-27'
    );
} catch (Error $e) {
    echo "Caught Error: " . $e->getMessage() . PHP_EOL;
}