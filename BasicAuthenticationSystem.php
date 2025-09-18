<?php
// Basic Authentication System

// Predefined username and password (constants)
define("USERNAME", "admin");
define("PASSWORD", "12345");

// Take user input
echo "Enter username: ";
$inputUser = trim(fgets(STDIN));

echo "Enter password: ";
$inputPass = trim(fgets(STDIN));

// Authentication check
if ($inputUser === USERNAME && $inputPass === PASSWORD) {
    echo "Login successful! Welcome, " . USERNAME . ".";
} else {
    echo "Login failed! Invalid username or password.";
}
?>
