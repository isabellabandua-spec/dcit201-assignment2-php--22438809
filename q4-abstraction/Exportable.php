<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 4: Abstraction (Report Exporters) - Exportable interface
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
