<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pharmacy Management System</title>
    <link rel="stylesheet" href="assets/css/style.css"> <!-- Link to external stylesheet -->
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }

        h1 {
            color: #333;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        ul li {
            margin: 10px 0;
        }

        ul li a {
            font-size: 18px;
            color: #007bff;
            text-decoration: none;
            transition: color 0.3s;
        }

        ul li a:hover {
            color: #0056b3;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            text-decoration: none;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<h1>Pharmacy Management System</h1>

<h2>Welcome to the Dashboard, <?= htmlspecialchars($_SESSION['user']); ?></h2>
<p>Select a module from below:</p>

<ul>
    <li><a href="inventory/view_inventory.php">📦 Inventory</a></li>
    <li><a href="sales/view_sales.php">💰 Sales</a></li>
    <li><a href="customer/view_customer.php">👥 Customers</a></li>
    <li><a href="prescriptions/view_prescriptions.php">📄 Prescriptions</a></li>
    <li><a href="reports/sales_report.php">📈 Reports</a></li>
</ul>

<!-- Logout Button -->
<a href="auth/logout.php" class="logout-btn">🚪 Logout</a>

</body>
</html>
