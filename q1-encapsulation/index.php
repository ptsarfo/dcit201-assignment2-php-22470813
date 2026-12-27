<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 1: Encapsulation - index
 */

require_once 'StudentRecord.php';
$record = new StudentRecord("22470813","Prince Theophilus Sarfo");
echo "Add DCIT 201 (78): " . ($record->addScore("DCIT 201", 78) ? "accepted" : "rejected") . "\n";
echo "Add MATH 223 (64.5): " . ($record->addScore("MATH 223", 64.5) ? "accepted" : "rejected") . "\n";
echo "Add DCIT 207 (85): " . ($record->addScore("DCIT 207", 85) ? "accepted" : "rejected") . "\n";
echo "Add DCIT 211 (105, above 100): " . ($record->addScore("DCIT 211", 105) ? "accepted" : "rejected") . "\n";
echo "Add DCIT 201 (90, duplicate value): " . ($record->addScore("DCIT 201", 90) ? "accepted" : "rejected") . "\n";
echo "Add dcit201 (70, bad format): " . ($record->addScore("dcit201", 70) ? "accepted" : "rejected") . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "Grade DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade CBAS 210: " . $record->getGrade("CBAS 210") . "\n";
echo "Grade DCIT 207: " . $record->getGrade("DCIT 207") . "\n";
echo "Grade MATH 223: " . $record->getGrade("MATH 223") . "\n";



try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}


try {
    echo $record->scores;
} catch (Error $e) {
    echo "Accessing scores blocked: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "19812245";      
} catch (Error $e) {
    echo "Changing student Id is not allowed: " . $e->getMessage() . "\n";
}