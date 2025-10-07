<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

// Updated query to join with customers and medicines
$query = "SELECT prescriptions.*, customers.name AS customer_name, medicines.name AS medicine_name 
          FROM prescriptions 
          JOIN customers ON prescriptions.customer_id = customers.id 
          JOIN medicines ON prescriptions.medicine_id = medicines.id 
          ORDER BY prescriptions.prescription_date DESC";

$prescriptions = $conn->query($query);

if (!$prescriptions) {
    die("Query Failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Prescriptions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        h2 { margin-top: 0; }
        a.back { display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <a href="../dashboard.php" class="back">← Back to Dashboard</a>
    <h2>Prescription Records</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Medicine</th>
            <th>Quantity</th>
            <th>Prescription Date</th>
            <th>Doctor Name</th>
        </tr>
        <?php while ($row = $prescriptions->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['medicine_name']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['prescription_date'] ?></td>
                <td><?= htmlspecialchars($row['doctor_name']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
