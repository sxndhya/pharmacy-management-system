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
    <title>View Customer</title>
</head>
<body>
    <a href="../dashboard.php">← Dashboard</a> | 
    <a href="add_customer.php">+ Add Customer</a>

    <h2>Customer List</h2>

    <?php
    // Fetching customer data from the database
    $result = $conn->query("SELECT * FROM customers");
    if ($result->num_rows > 0) {
        echo '<table border="1">
                <tr>
                    <th>ID</th><th>Name</th><th>Phone</th><th>Address</th><th>Actions</th>
                </tr>';

        // Loop through each customer record and display it in the table
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['id']) . "</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['phone']) . "</td> <!-- Correct column name here -->
                    <td>" . htmlspecialchars($row['address']) . "</td>
                    <td><a href='edit_customer.php?id=" . htmlspecialchars($row['id']) . "'>Edit</a></td>
                  </tr>";
        }

        echo '</table>';
    } else {
        echo '<p>No customers found.</p>';
    }
    ?>
</body>
</html>
