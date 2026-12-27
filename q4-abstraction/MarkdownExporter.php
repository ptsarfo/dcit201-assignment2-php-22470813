<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 4: Abstraction - MarkdownExporter
 */

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return "# " . $this->title . "\n\n"
             . "| " . implode(" | ", $columns) . " |\n"
             . "|" . str_repeat(" --- |", count($columns)) . "\n";
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |\n";
    }

    public function getFileExtension(): string {
        return "md";     
    }
    protected function formatFooter(int $count): string {
        return "\n" . parent::formatFooter($count);
    }
}