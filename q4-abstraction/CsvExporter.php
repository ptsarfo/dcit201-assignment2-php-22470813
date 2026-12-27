<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 4: Abstraction - CsvExporter
 */

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string {
        return implode(",", $row) . "\n";     
    }

    public function getFileExtension(): string {
        return "csv";     
    }
}