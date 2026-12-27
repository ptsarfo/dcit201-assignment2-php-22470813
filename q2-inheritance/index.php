<?php
declare(strict_types = 1);
/*
 * Name: Prince Theophilus Sarfo
 * Student ID: 22470813
 * Question 2: Inheritance - index
 */

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg",120.0,"FD-001","2026-12-01");
$milo = new FoodItem("Nestle Milo",70,"FD-002","2027-01-17");
$iron  = new ElectronicItem("Binatone Iron",6000,"EL-001",8);                  
$phone = new SmartPhone("Samsung Galaxy S27",20500,"EL-002",12,512);            

echo $rice->getSummary() . "\n";
echo $milo->getSummary() . "\n";
echo $iron->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "Rice expired? " . ($rice->isExpired("2026-12-27") ? "yes" : "no") . "\n";
echo "Milo expired? " . ($milo->isExpired("2026-10-29") ? "yes" : "no") . "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . "\n";

echo "Phone is a Product? " . ($phone instanceof Product ? "yes" : "no") . "\n";
echo "Phone's parent class: " . get_parent_class($phone) . "\n";
echo "ElectronicItem's parent class: " . get_parent_class('ElectronicItem') . "\n";