<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 2: Inheritance - SmartPhone
 */

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem {
    public function __construct(
        string $name,                 
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb  
    ) {
        parent::__construct($name, $price, $sku,$warrantyMonths);  
    }

    public function getSummary(): string {
        return parent::getSummary() . " | Storage: " . $this->storageGb . "GB";
    }
  
}