<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 4: Abstraction (Report Exporters) - test program
 * Run:        php index.php
 */

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Save output/ next to this file, whatever folder the script is run from.
chdir(__DIR__);

echo "Question 4: Abstraction\n\n";

$rows = [
    ['student_id' => '10012345', 'name' => 'Ama Mensah',     'lab1' => 18, 'lab2' => 17, 'total' => 35],
    ['student_id' => '10012346', 'name' => 'Kwame Boateng',  'lab1' => 15, 'lab2' => 19, 'total' => 34],
    ['student_id' => '10012347', 'name' => 'Esi Owusu',      'lab1' => 20, 'lab2' => 16, 'total' => 36],
    ['student_id' => '10012348', 'name' => 'Yaw Asante',     'lab1' => 12, 'lab2' => 14, 'total' => 26],
];

$title = 'DCIT 201 Lab Scores';
$date  = '2026-12-27';

$exporters = [new CsvExporter($title, $date), new MarkdownExporter($title, $date)];

foreach ($exporters as $exporter) {
    echo get_class($exporter) . "\n";
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab_scores') . "\n\n";
}

echo "Checks\n";
$csv = $exporters[0];
echo 'CsvExporter instanceof Exportable: ' . var_export($csv instanceof Exportable, true) . "\n";
echo 'CsvExporter instanceof ReportExporter: ' . var_export($csv instanceof ReportExporter, true) . "\n";
echo 'ReportExporter uses traits: ' . implode(', ', class_uses(ReportExporter::class)) . "\n";
echo 'stamp(): ' . $csv->stamp($date) . "\n";

try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo get_class($e) . ": {$e->getMessage()}\n";
}

try {
    $csv->export([]);
} catch (InvalidArgumentException $e) {
    echo "Empty export rejected: {$e->getMessage()}\n";
}
