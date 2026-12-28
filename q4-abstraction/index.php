<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Name' => 'Ama Mensah', 'Lab 1' => 85, 'Lab 2' => 90],
    ['Name' => 'Kojo Asare', 'Lab 1' => 72, 'Lab 2' => 78],
    ['Name' => 'Esi Owusu', 'Lab 1' => 88, 'Lab 2' => 95]
];

$title = "DCIT 201 Lab Scores";
$date = "2026-12-28";

$csv = new CsvExporter($title, $date);
$markdown = new MarkdownExporter($title, $date);

echo "CSV REPORT\n";
echo $csv->export($rows) . "\n\n";

echo "MARKDOWN REPORT\n";
echo $markdown->export($rows) . "\n\n";

$csvPath = saveReport($csv, $rows, "scores");
$markdownPath = saveReport($markdown, $rows, "scores");

echo "SAVED FILES\n";
echo "output/" . basename($csvPath) . "\n";
echo "output/" . basename($markdownPath) . "\n";

echo "\nABSTRACT CLASS TEST\n";

try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}