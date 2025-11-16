<!DOCTYPE html>
<html>
<head>
    <title>Taxi Fare Calculator</title>
</head>
<body>
    <h2>Taxi Fare Calculator</h2>

    <form action="taxifare.php" method="post">
        <label>Passenger Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Distance Traveled (km):</label>
        <input type="number" step="0.01" name="distance" required><br><br>

        <label>Waiting Time (minutes):</label>
        <input type="number" name="waiting" required><br><br>

        <label>Night Time Trip?</label>
        <input type="checkbox" name="night"><br><br>

        <input type="submit" value="Calculate Fare">
    </form>
</body>
</html>