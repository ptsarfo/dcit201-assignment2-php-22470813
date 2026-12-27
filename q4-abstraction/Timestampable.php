<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 4: Abstraction - Timestampable
 */

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on " . $date;
    }
}