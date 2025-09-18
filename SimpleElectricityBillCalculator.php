<?php
// Simple Electricity Bill Calculator

// Take input from user
echo "Enter units consumed: ";
$units = (int)trim(fgets(STDIN));
$bill = 0;

// Billing logic with slabs
if ($units <= 100) {
    $bill = $units * 5;
} elseif ($units <= 200) {
    $bill = (100 * 5) + (($units - 100) * 10);
} else {
    $bill = (100 * 5) + (100 * 10) + (($units - 200) * 15);
}

// Display result
echo "Total units consumed: $units\n";
echo "Total Bill Amount: $" . $bill;
?>
