<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include('../config/db.php');

// Fetch the customer data if 'id' is set in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare and execute the query to fetch the customer data
    $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // If customer data is found, fetch it
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $phone = $row['phone'];  // Corrected column name
        $address = $row['address'];
    } else {
        // If no customer found, show an error message
        echo "Customer not found!";
        exit();
    }

    $stmt->close();
} else {
    // If 'id' is not set in the URL, redirect back to the customer list page
    echo "Invalid request!";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
</head>
<body>
    <a href="../dashboard.php">← Dashboard</a> | 
    <a href="view_customer.php">👥 View Customers</a>

    <h2>Edit Customer</h2>

    <!-- Edit Form to Update Customer Details -->
    <form method="POST" action="update_customer.php">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" required><br><br>

        <label>Address:</label><br>
        <textarea name="address" required><?= htmlspecialchars($address) ?></textarea><br><br>

        <button type="submit">Update Customer</button>
    </form>
</body>
</html>
