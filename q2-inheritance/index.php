<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 2: Inheritance Testing

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCT SYSTEM\n";
echo "==========================\n\n";

// Creating food items
$food1 = new FoodItem("Milk", 25.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Bread", 15.00, "FD002", "2027-01-15");

echo "FOOD ITEMS\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n\n";

// Creating electronic items
$laptop = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "SP001",
    12,
    256
);

echo "ELECTRONIC ITEMS\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Testing discount
echo "DISCOUNT TEST\n";
$phone->applyDiscount(10);
echo "Phone price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n\n";

// Testing inheritance
echo "INHERITANCE TEST\n";
echo "Phone is a Product: "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "Phone is an ElectronicItem: "
    . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";

echo "Parent of SmartPhone: "
    . get_parent_class(SmartPhone::class) . "\n";

// Testing final method
echo "\nFINAL METHOD TEST\n";
echo "SKU: " . $phone->getSku() . "\n";
echo "Warranty: " . $phone->getWarrantyMonths() . " months\n";
echo "Storage: " . $phone->getStorageGB() . "GB\n";

// Testing invalid discount
echo "\nINVALID DISCOUNT TEST\n";
try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
