<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include('../config/db.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_inventory.php");
    exit();
}

$id = intval($_GET['id']);
$med = $conn->query("SELECT * FROM medicines WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry'];

    $conn->query("UPDATE medicines 
                  SET name='$name', quantity=$quantity, price=$price, expiry_date='$expiry' 
                  WHERE id=$id");

    header("Location: view_inventory.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Medicine</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background-color: pink;">
    <div style="padding: 20px;">
        <a href="../dashboard.php" style="text-decoration: none; font-weight: bold;">← Dashboard</a>
        <h2>Edit Medicine</h2>
        <form method="POST">
            <label>Name:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($med['name']) ?>" required><br>
            
            <label>Quantity:</label><br>
            <input type="number" name="quantity" value="<?= htmlspecialchars($med['quantity']) ?>" required><br>
            
            <label>Price:</label><br>
            <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($med['price']) ?>" required><br>
            
            <label>Expiry Date:</label><br>
            <input type="date" name="expiry" value="<?= htmlspecialchars($med['expiry_date']) ?>" required><br><br>
            
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
