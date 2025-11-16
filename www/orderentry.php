<!DOCTYPE html>
<html>
<head>
    <title>Order Entry</title>
</head>
<body>
    <h2>Product Order Form</h2>
    <form action="processorder.php" method="post">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Quantity: <input type="number" name="quantity" min="1" required><br><br>
        Product: <input type="text" name="product" required><br><br>
        Notes: <textarea name="notes" rows="3" cols="30"></textarea><br><br>
        <input type="submit" value="Submit Order">
    </form>
</body>
</html>