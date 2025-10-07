<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');
$today = date('Y-m-d');
$expired = $conn->query("SELECT * FROM medicines WHERE expiry_date < '$today'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Expired Medicines</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include('../includes/sidebar.php'); ?>
    <div class="main">
        <h2>Expired Medicines</h2>
        <table border="1">
            <tr>
                <th>Name</th>
                <th>Quantity</th>
                <th>Expiry Date</th>
            </tr>
            <?php while ($row = $expired->fetch_assoc()): ?>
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
