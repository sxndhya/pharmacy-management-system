<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');
$sales = $conn->query("SELECT * FROM sales ORDER BY sale_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales Report</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        h2 { margin-top: 0; }
        .back-link { margin-bottom: 15px; display: inline-block; }
    </style>
</head>
<body>
    <a href="../dashboard.php" class="back-link">← Back to Dashboard</a>

    <h2>Sales Report</h2>
    <table>
        <tr>
            <th>Sale ID</th>
            <th>Medicine</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Date</th>
        </tr>
        <?php while ($row = $sales->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['medicine_name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['total_price'] ?></td>
                <td><?= $row['sale_date'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
