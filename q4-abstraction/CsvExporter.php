<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 4: Abstraction (Report Exporters) - CsvExporter class
 */

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function toCsvLine(array $values): string
    {
        // Quote values that contain commas, quotes or new lines.
        $cells = array_map(static function (mixed $value): string {
            $text = (string) $value;
            if (strpbrk($text, ",\"\n") !== false) {
                return '"' . str_replace('"', '""', $text) . '"';
            }
            return $text;
        }, $values);

        return implode(',', $cells);
    }
}
