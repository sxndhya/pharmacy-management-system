<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['file'])) {
    $customer_name = $_POST['customer_name'];
    $file_name = basename($_FILES['file']['name']);
    $target_dir = "../uploads/";
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
        $conn->query("INSERT INTO prescriptions (customer_name, file_name, uploaded_at)
                      VALUES ('$customer_name', '$file_name', NOW())");
        $message = "Prescription uploaded successfully.";
    } else {
        $message = "Failed to upload prescription.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Prescription</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include('../includes/sidebar.php'); ?>
    <div class="main">
        <h2>Upload Prescription</h2>
        <?php if ($message): ?>
            <p style="color:green;"><?= $message ?></p>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <label>Customer Name:</label><br>
            <input type="text" name="customer_name" required><br>

            <label>Upload Prescription (PDF/JPG/PNG):</label><br>
            <input type="file" name="file" accept=".pdf, .jpg, .jpeg, .png" required><br><br>

            <button type="submit">Upload</button>
        </form>
    </div>
</body>
</html>
