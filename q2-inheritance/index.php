<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = "2026-12-27";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-15");
$milk = new FoodItem("Evaporated Milk", 18.50, "FD-002", "2026-11-30");
$kettle = new ElectronicItem("Electric Kettle", 180.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A55", 4500.00, "SP-201", 24, 256);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Is Jasmine Rice expired on $today? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is Evaporated Milk expired on $today? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

echo "Applying 10% discount to SmartPhone...\n";
$phone->applyDiscount(10.0);
echo "Updated SmartPhone: " . $phone->getSummary() . "\n\n";

echo "Is SmartPhone instanceof Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
