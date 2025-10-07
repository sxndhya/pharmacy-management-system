<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry'];

    $conn->query("INSERT INTO medicines (name, quantity, price, expiry_date) 
                  VALUES ('$name', $quantity, $price, '$expiry')");
    header("Location: view_inventory.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Medicine</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<a href="../dashboard.php">← Back to Dashboard</a> | 
<a href="view_inventory.php">View Inventory</a>

<h2>Add New Medicine</h2>
<form method="POST">
    <label>Medicine Name:</label><br>
    <input type="text" name="name" required><br>

    <label>Quantity:</label><br>
    <input type="number" name="quantity" required><br>

    <label>Price:</label><br>
    <input type="number" step="0.01" name="price" required><br>

    <label>Expiry Date:</label><br>
    <input type="date" name="expiry" required><br><br>

    <button type="submit">Add Medicine</button>
</form>

</body>
</html>
