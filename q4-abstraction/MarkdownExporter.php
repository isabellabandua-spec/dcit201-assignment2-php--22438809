<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 4: Abstraction (Report Exporters) - MarkdownExporter class
 */

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}" . PHP_EOL . PHP_EOL
            . $this->toTableLine($columns) . PHP_EOL
            . '|' . str_repeat(' --- |', count($columns));
    }

    protected function formatRow(array $row): string
    {
        return $this->toTableLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        // Blank line so the footer is not read as part of the table.
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    private function toTableLine(array $values): string
    {
        $cells = array_map(static fn (mixed $v): string => str_replace('|', '\|', (string) $v), $values);
        return '| ' . implode(' | ', $cells) . ' |';
    }
}
