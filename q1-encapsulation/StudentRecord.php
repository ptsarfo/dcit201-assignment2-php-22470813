<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 1: Encapsulation - StudentRecord
 */
class StudentRecord{
    public function __construct(
        public readonly string $studentId,
        private string $name
    ){
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }
    }
}
