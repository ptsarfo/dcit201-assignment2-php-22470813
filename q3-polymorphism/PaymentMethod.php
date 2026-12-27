<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 3: Polymorphism - PaymentMethod
 */

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}