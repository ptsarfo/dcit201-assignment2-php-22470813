<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 2: Inheritance - ElectronicItem
 */

require_once 'Product.php';

class ElectronicItem extends Product {
    public function __construct(
        string $name,                 
        float $price,
        string $sku,
        protected int $warrantyMonths  
    ) {
        parent::__construct($name, $price, $sku);  
    }

    public function getSummary(): string {
        return parent::getSummary() . " | Warranty: " . $this->warrantyMonths . "months";
    }
  
}