<?php
// Get and check form data
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
$product = filter_input(INPUT_POST, 'product', FILTER_SANITIZE_STRING);
$notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_STRING);

// Validate inputs
if (!$email || $quantity < 1) {
    echo "Invalid email or quantity.";
    exit;
}

// Show order summary
echo "<h2>Order Summary</h2>";
echo "----------------------------<br>";
echo "Name: " . htmlspecialchars($name) . "<br>";
echo "Email: " . htmlspecialchars($email) . "<br>";
echo "Product: " . htmlspecialchars($product) . "<br>";
echo "Quantity: " . htmlspecialchars($quantity) . "<br>";
echo "Notes: " . htmlspecialchars($notes) . "<br>";
echo "----------------------------<br>";
echo "<b>Status:</b> Order Processed Successfully!";
?>