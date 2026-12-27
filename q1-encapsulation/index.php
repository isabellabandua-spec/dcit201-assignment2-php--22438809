<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 1: Encapsulation (Student Academic Record) - test program
 * Run:        php index.php
 */

require_once __DIR__ . '/StudentRecord.php';

function yesNo(bool $value): string
{
    return $value ? 'accepted' : 'rejected';
}

echo "Question 1: Encapsulation\n\n";

// Invalid ID in the constructor
try {
    new StudentRecord('1234', 'Short Id');
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: {$e->getMessage()}\n";
}

$record = new StudentRecord('22438809', '  Bandua Issabella Selasi Dzifa  ');
echo "Created record for {$record->getName()} (ID {$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

echo "Adding valid scores\n";
$valid = ['DCIT 201' => 85.0, 'DCIT 203' => 77.5, 'MATH 223' => 62.0, 'STAT 111' => 48.0, 'UGRC 150' => 40.0];
foreach ($valid as $code => $score) {
    echo "addScore('{$code}', {$score}): " . yesNo($record->addScore($code, $score)) . "\n";
}

echo "\nInvalid scores\n";
echo "addScore('DCIT 205', 105): " . yesNo($record->addScore('DCIT 205', 105)) . " (score above 100)\n";
echo "addScore('DCIT 205', -3): " . yesNo($record->addScore('DCIT 205', -3)) . " (score below 0)\n";
echo "addScore('DCIT 201', 90): " . yesNo($record->addScore('DCIT 201', 90)) . " (duplicate course)\n";
echo "addScore('dcit201', 70): " . yesNo($record->addScore('dcit201', 70)) . " (bad course code)\n";
echo "addScore('DCI 2011', 70): " . yesNo($record->addScore('DCI 2011', 70)) . " (bad course code)\n";

echo "\nSummary\n";
echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "getScore('DCIT 203'): {$record->getScore('DCIT 203')}\n";

echo "\nGrades\n";
foreach ([...array_keys($valid), 'DCIT 299'] as $code) {
    $score = $record->getScore($code);
    $shown = $score === null ? 'not added' : (string) $score;
    echo "{$code} ({$shown}): {$record->getGrade($code)}\n";
}

echo "\nEncapsulation checks\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}
echo "Name is still: {$record->getName()}\n";

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo get_class($e) . ": {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo get_class($e) . ": {$e->getMessage()}\n";
}
echo "Student ID is still: {$record->studentId}\n";
