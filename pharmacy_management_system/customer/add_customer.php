<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];  // Update the variable to match the column name
    $address = $_POST['address'];

    // Prepare the SQL query with the correct column name
    $stmt = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");

    if ($stmt === false) {
        // Output the error if preparing the statement fails
        $error = "Failed to prepare the SQL query: " . $conn->error;
    } else {
        // Bind the variables to the prepared statement
        $stmt->bind_param("sss", $name, $phone, $address);

        // Execute the statement
        if ($stmt->execute()) {
            $success = "Customer added successfully!";
            // Redirect to another page after successful insertion
            header("Location: view_customer.php?success=Customer added successfully!");
            exit();
        } else {
            $error = "Error adding customer: " . $stmt->error;
        }

        // Close the prepared statement after execution
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
</head>
<body>
    <a href="../dashboard.php">← Dashboard</a> | 
    <a href="view_customer.php">👥 View Customers</a>

    <h2>Add New Customer</h2>

    <?php if ($success): ?>
        <p style="color:green;"><?= htmlspecialchars($success) ?></p>
    <?php elseif ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Phone:</label><br>  <!-- Update the input field name to 'phone' -->
        <input type="text" name="phone" required><br><br>

        <label>Address:</label><br>
        <textarea name="address" required></textarea><br><br>

        <button type="submit">Add Customer</button>
    </form>
</body>
</html>
