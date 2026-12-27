<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 3: Polymorphism - MobileMoney
 */

require_once 'PaymentMethod.php';
require_once 'Network.php';

class MobileMoney implements PaymentMethod {
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone must be 10 digits starting with 0");
        }
    }
    public function getName(): string {
        return "Mobile Money (" . $this->network->value . " " . $this->phone . ")";
    }
    public function getFee(float $amount): float {
        return $amount * 0.01;
    }
}