<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $stream = fopen('php://memory', 'w+');

        fputcsv($stream, $row, ',', '"', '');

        rewind($stream);

        $line = stream_get_contents($stream);

        fclose($stream);

        return rtrim($line, "\r\n");
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}