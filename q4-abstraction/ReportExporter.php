<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 4: Abstraction (Report Exporters) - ReportExporter abstract class
 */

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "{$count} records. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('Cannot export an empty list of rows.');
        }

        $lines = [$this->formatHeader(array_keys(reset($rows)))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}
