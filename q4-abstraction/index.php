<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 4: Abstraction - index
 */

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string {
    if (!is_dir('output')) {
        mkdir('output');               
    }
    $path = 'output/' . $basename . '.' . $e->getFileExtension();    
    file_put_contents($path, $e->export($rows));            
    return $path;
}

$rows = [
    ["student_id" => "22470613", "name" => "Ama Mensah", "score" => 88],
    ["student_id" => "22447819", "name" => "Kojo Bempah", "score" => 73],
    ["student_id" => "22461039", "name" => "Kwaku Asempa", "score" => 59],
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-27");
$md  = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-27"); 

echo $csv->export($rows) . "\n";
echo $md->export($rows) . "\n";
echo "Saved: " . saveReport($csv, $rows, "lab-scores") . "\n";
echo "Saved: " . saveReport($md, $rows, "lab-scores") . "\n";

try {
    new ReportExporter("Test", "2026-12-27");
} catch (Error $e) {
    echo "ReportExporter blocked: " . $e->getMessage() . "\n";
}