<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

// Prepare and execute the query to get sales data
$stmt = $conn->prepare("SELECT sales.*, medicines.name AS medicine_name 
                        FROM sales 
                        JOIN medicines ON sales.medicine_id = medicines.id");
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Records</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .top-bar {
            margin-bottom: 20px;
        }
        .btn-dashboard {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .main {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        .btn-view {
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <!-- Dashboard Button at the top -->
    <div class="top-bar">
        <a href="dashboard.php" class="btn-dashboard">🏠 Go to Dashboard</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <h2>Sales History</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through the sales records and display them in the table
                while ($row = $result->fetch_assoc()) {
                    // Format date to dd/mm/yyyy
                    $sale_date = date("d/m/Y", strtotime($row['sale_date']));
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['customer_name']}</td>
                            <td>{$row['medicine_name']}</td>
                            <td>{$row['quantity']}</td>
                            <td>₹{$row['total_price']}</td>
                            <td>{$sale_date}</td>
                            <td><a href='invoice.php?id={$row['id']}' target='_blank' class='btn-view' title='View Invoice'>View Invoice</a></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
