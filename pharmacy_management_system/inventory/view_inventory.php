<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Inventory</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background-color: pink;">
    <div style="padding: 20px;">
        <a href="../dashboard.php" style="text-decoration: none; font-weight: bold;">← Dashboard</a>
        <h2>Medicine Inventory</h2>
        <a href="add_medicine.php" style="font-weight: bold;">+ Add Medicine</a><br><br>

        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th><th>Name</th><th>Quantity</th><th>Price</th><th>Expiry Date</th><th>Actions</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM medicines");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['quantity']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['expiry_date']}</td>
                        <td>
                            <a href='edit_medicine.php?id={$row['id']}'>Edit</a> |
                            <a href='delete_medicine.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
