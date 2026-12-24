<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 2: Test program for the shop products
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A16', 2500, 'PH-001', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\n--- Expiry check ---\n";
$today = '2026-12-24';
echo "Rice expired on $today: " . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Milk expired on $today: " . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n";

echo "\n--- 10% discount on the phone ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
printf("New price of %s: GHS %.2f\n", $phone->getSku(), $phone->getPrice());

echo "\n--- Is a SmartPhone a Product? ---\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class($kettle) . "\n";
