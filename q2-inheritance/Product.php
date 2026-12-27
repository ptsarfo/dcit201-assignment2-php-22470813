<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 2: Inheritance - Product
 */

class Product {
    public function __construct(
        protected string $name,    
        protected float $price,  
        private string $sku     
    ) {}

    final public function getSku(): string {
        return $this->sku;
    }
    public function getPrice(): float {
        return $this->price;
    }
    public function getSummary(): string {
        return $this->name . " (" . $this->getSku() . ") - GHS " . number_format($this->price, 2);
    }
    public function applyDiscount(float $percent): void {
        $this->price = $this->price * (1-$percent/100);
    }
}