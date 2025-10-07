<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include('../config/db.php');

// Check if the form is submitted and 'id' is provided
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Prepare and execute the update query
    $stmt = $conn->prepare("UPDATE customers SET name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $phone, $address, $id);

    if ($stmt->execute()) {
        // Redirect to the customer view page after a successful update
        header("Location: view_customer.php");
        exit();
    } else {
        echo "Error updating customer. Please try again.";
    }

    $stmt->close();
} else {
    // Redirect if 'id' is missing
    echo "Invalid request!";
    exit();
}
