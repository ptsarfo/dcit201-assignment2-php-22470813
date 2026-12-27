<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 3: Polymorphism - CardPayment
 */

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod {
    public function __construct (
        private string $cardNumber
    ) {}

    public function getName(): string {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float {
        return $amount * (2.5/100);
    }
}