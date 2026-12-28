<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');

        return "# " . $this->title . "\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($separator);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];

        foreach ($row as $value) {
            $cells[] = str_replace('|', '\|', (string) $value);
        }

        return "| " . implode(" | ", $cells) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}