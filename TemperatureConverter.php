<?php
// Temperature Converter

// Constants for formulas
define("TO_FAHRENHEIT", 1);
define("TO_CELSIUS", 2);

// Ask user for temperature value
echo "Enter temperature value: ";
$value = (float)readline();

// Ask user for conversion choice
echo "Choose conversion:\n";
echo "1. Celsius to Fahrenheit\n";
echo "2. Fahrenheit to Celsius\n";
$choice = (int)readline();

// Conversion using switch
switch ($choice) {
    case TO_FAHRENHEIT:
        $result = ($value * 9/5) + 32;
        echo "$value °C = $result °F";
        break;

    case TO_CELSIUS:
        $result = ($value - 32) * 5/9;
        echo "$value °F = $result °C";
        break;

    default:
        echo "Invalid choice! Please select 1 or 2.";
}
?>
