<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 4: Abstraction (Report Exporters) - saveReport() function
 */

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';
    if (!is_dir($folder) && !mkdir($folder, 0777, true) && !is_dir($folder)) {
        throw new RuntimeException("Could not create folder \"{$folder}\".");
    }

    $path = "{$folder}/{$basename}.{$e->getFileExtension()}";
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write \"{$path}\".");
    }

    return $path;
}
