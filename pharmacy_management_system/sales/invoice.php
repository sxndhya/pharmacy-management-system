<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include('../config/db.php');

// Check if an ID is passed
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$id = $_GET['id'];

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT sales.*, medicines.name AS medicine_name, medicines.price 
                        FROM sales 
                        JOIN medicines ON sales.medicine_id = medicines.id 
                        WHERE sales.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$sale = $result->fetch_assoc();

if (!$sale) {
    echo "<p>Sale record not found.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= htmlspecialchars($sale['id']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .invoice-container {
            padding: 20px;
            max-width: 600px;
            margin: auto;
            border: 1px solid #ccc;
            margin-top: 40px;
            background-color: #ffffff;
            border-radius: 8px;
        }
        .invoice h2 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .invoice p {
            font-size: 16px;
            margin: 8px 0;
        }
        .invoice button, .btn-dashboard {
            padding: 10px 20px;
            margin-top: 20px;
            display: inline-block;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .invoice button {
            background-color: #007bff;
        }
        .btn-dashboard {
            background-color: #28a745;
        }
        .btn-dashboard:hover, .invoice button:hover {
            background-color: #0056b3;
            cursor: pointer;
        }
        .invoice p strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice">
            <h2>Pharmacy Invoice</h2>
            <p><strong>Invoice ID:</strong> <?= htmlspecialchars($sale['id']) ?></p>
            <p><strong>Customer:</strong> <?= htmlspecialchars($sale['customer_name']) ?></p>
            <p><strong>Medicine:</strong> <?= htmlspecialchars($sale['medicine_name']) ?></p>
            <p><strong>Quantity:</strong> <?= htmlspecialchars($sale['quantity']) ?></p>
            <p><strong>Price per unit:</strong> ₹<?= htmlspecialchars($sale['price']) ?></p>
            <p><strong>Total:</strong> ₹<?= htmlspecialchars($sale['total_price']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($sale['sale_date']) ?></p>
            <button onclick="window.print()">🖨️ Print Invoice</button>
        </div>

        <a href="../dashboard.php" class="btn-dashboard">🏠 Go to Dashboard</a>
    </div>
</body>
</html>
