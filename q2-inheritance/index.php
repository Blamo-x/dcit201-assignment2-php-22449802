<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = "2026-12-28";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-03-15");
$milk = new FoodItem("Fresh Milk", 25, "FD-002", "2026-12-20");
$fan = new ElectronicItem("Desk Fan", 350, "EL-001", 12);
$phone = new SmartPhone("Smartphone", 2500, "SP-001", 24, 128);

echo "PRODUCT SUMMARIES\n";

foreach ([$rice, $milk, $fan, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\nEXPIRY TESTS ON " . $today . "\n";

echo "Rice expired: " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired: " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

echo "\nDISCOUNT TESTS\n";

echo "Phone SKU: " . $phone->getSku() . "\n";

printf("Original price: GHS %.2f\n", $phone->getPrice());

$phone->applyDiscount(10);

echo "After 10% discount: " . $phone->getSummary() . "\n";

try {
    $phone->applyDiscount(110);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

printf("Price after rejected discount: GHS %.2f\n", $phone->getPrice());

echo "\nINHERITANCE TESTS\n";

echo "SmartPhone is a Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";