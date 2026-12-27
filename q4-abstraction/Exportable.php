<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 4: Abstraction - Exportable
 */

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}