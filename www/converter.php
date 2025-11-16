<?php
// Retrieve and validate the 'value' parameter as a float
$value = filter_input(INPUT_GET, 'value', FILTER_VALIDATE_FLOAT);

// Retrieve and sanitize 'from' and 'to' parameters
$from = isset($_GET['from']) ? htmlspecialchars($_GET['from']) : '';
$to = isset($_GET['to']) ? htmlspecialchars($_GET['to']) : '';

// Define valid units
$valid_units = ['km', 'mi', 'm'];

// Check if inputs are valid
if ($value === false || !in_array($from, $valid_units) || !in_array($to, $valid_units)) {
    echo "Invalid input. Please check your values and try again.";
    exit;
}

// Conversion factors to kilometers
$to_km_factors = [
    'km' => 1,
    'mi' => 1.609,
    'm' => 0.001
];

// Conversion factors from kilometers
$from_km_factors = [
    'km' => 1,
    'mi' => 1 / 1.609,
    'm' => 1000
];

// Convert to kilometers first, then to target unit
$km = $value * $to_km_factors[$from];
$result = $km * $from_km_factors[$to];

// Display the result securely
echo "<h2>Distance Conversion Result</h2>";
echo "<p>" . htmlspecialchars($value) . " $from = " . number_format($result, 2) . " $to</p>";
?>