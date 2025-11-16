<?php
// Retrieve and validate form inputs
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$distance = filter_input(INPUT_POST, 'distance', FILTER_VALIDATE_FLOAT);
$waiting = filter_input(INPUT_POST, 'waiting', FILTER_VALIDATE_INT);
$night = isset($_POST['night']); // true if checked

// Check for invalid inputs
if (empty($name) || $distance === false || $waiting === false || $distance < 0 || $waiting < 0) {
    echo "<p style='color:red;'>Invalid input detected. Please fill out all fields correctly.</p>";
    echo "<a href='taxiride.php'>Go Back</a>";
    exit;
}

// Fare computation rules
$baseFare = 45.00;
$distanceCharge = $distance * 13.50;
$waitingCharge = $waiting * 2.00;
$subtotal = $baseFare + $distanceCharge + $waitingCharge;

// Add 20% surcharge if night trip
$surcharge = $night ? $subtotal * 0.20 : 0;
$totalFare = $subtotal + $surcharge;

// Display the result
echo "<h3>Hello, " . htmlspecialchars($name) . "!</h3>";
echo "<b>Taxi Fare Summary:</b><br>";
echo "-----------------------<br>";
echo "Base Fare: ₱" . number_format($baseFare, 2) . "<br>";
echo "Distance Charge (" . htmlspecialchars($distance) . " km): ₱" . number_format($distanceCharge, 2) . "<br>";
echo "Waiting Time Charge (" . htmlspecialchars($waiting) . " mins): ₱" . number_format($waitingCharge, 2) . "<br>";

if ($night) {
    echo "Night Trip Surcharge (20%): ₱" . number_format($surcharge, 2) . "<br>";
}

echo "-----------------------<br>";
echo "<b>Total Fare: ₱" . number_format($totalFare, 2) . "</b><br><br>";
echo "<a href='taxiride.php'>Calculate Another Fare</a>";
?>
