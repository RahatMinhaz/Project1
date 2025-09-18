<?php
// Number Classifier with user input

echo "Enter a number: ";
$number = trim(fgets(STDIN)); // takes input from user

// Classify the number
if ($number > 0) {
    echo "The number $number is Positive.";
} elseif ($number < 0) {
    echo "The number $number is Negative.";
} else {
    echo "The number is Zero.";
}
?>
