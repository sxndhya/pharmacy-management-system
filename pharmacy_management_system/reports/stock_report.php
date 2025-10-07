<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');
$result = $conn->query("SELECT name, quantity, expiry_date FROM medicines");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock Report</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include('../includes/sidebar.php'); ?>
    <div class="main">
        <h2>Stock Report</h2>
        <table border="1">
            <tr>
                <th>Medicine Name</th>
                <th>Quantity</th>
                <th>Expiry Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= $row['expiry_date'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
