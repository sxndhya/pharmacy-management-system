<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = htmlspecialchars($_POST['customer_name']); // Sanitized input
    $medicine_id = (int) $_POST['medicine_id'];
    $quantity = (int) $_POST['quantity'];

    // Get medicine info
    $stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $medicine_id);
    $stmt->execute();
    $medicine = $stmt->get_result()->fetch_assoc();

    if (!$medicine) {
        $error = "Medicine not found.";
    } elseif ($medicine['quantity'] < $quantity) {
        $error = "Not enough stock available.";
    } else {
        $total_price = $medicine['price'] * $quantity;

        // Insert sale
        $insert = $conn->prepare("INSERT INTO sales (customer_name, medicine_id, quantity, total_price, sale_date) 
                                  VALUES (?, ?, ?, ?, NOW())");
        $insert->bind_param("siid", $customer_name, $medicine_id, $quantity, $total_price);
        
        if ($insert->execute()) {
            // Update stock
            $update = $conn->prepare("UPDATE medicines SET quantity = quantity - ? WHERE id = ?");
            $update->bind_param("ii", $quantity, $medicine_id);
            $update->execute();

            // Redirect to view sales
            header("Location: view_sales.php");
            exit();
        } else {
            $error = "Error in processing the sale. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Sale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .main {
            max-width: 500px;
            margin: auto;
            padding: 20px;
        }
        label, input, select {
            display: block;
            margin-top: 10px;
            width: 100%;
        }
        button {
            padding: 10px;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-dashboard {
            display: inline-block;
            margin-top: 20px;
            padding: 10px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
        }
        .error {
            color: red;
            margin-top: 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="main">
        <h2>New Sale</h2>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Customer Name:</label>
            <input type="text" name="customer_name" required>

            <label>Select Medicine:</label>
            <select name="medicine_id" required>
                <option value="">--Select Medicine--</option>
                <?php
                $meds = $conn->query("SELECT * FROM medicines WHERE quantity > 0");
                while ($row = $meds->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']} ({$row['quantity']} in stock)</option>";
                }
                ?>
            </select>

            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" required>

            <button type="submit">Complete Sale</button>
        </form>

        <a href="../dashboard.php" class="btn-dashboard">🏠 Go to Dashboard</a>
    </div>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}
include('../config/db.php');

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = htmlspecialchars($_POST['customer_name']); // Sanitized input
    $medicine_id = (int) $_POST['medicine_id'];
    $quantity = (int) $_POST['quantity'];

    // Get medicine info
    $stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $medicine_id);
    $stmt->execute();
    $medicine = $stmt->get_result()->fetch_assoc();

    if (!$medicine) {
        $error = "Medicine not found.";
    } elseif ($medicine['quantity'] < $quantity) {
        $error = "Not enough stock available.";
    } else {
        $total_price = $medicine['price'] * $quantity;

        // Insert sale
        $insert = $conn->prepare("INSERT INTO sales (customer_name, medicine_id, quantity, total_price, sale_date) 
                                  VALUES (?, ?, ?, ?, NOW())");
        $insert->bind_param("siid", $customer_name, $medicine_id, $quantity, $total_price);
        
        if ($insert->execute()) {
            // Update stock
            $update = $conn->prepare("UPDATE medicines SET quantity = quantity - ? WHERE id = ?");
            $update->bind_param("ii", $quantity, $medicine_id);
            $update->execute();

            // Redirect to view sales
            header("Location: view_sales.php");
            exit();
        } else {
            $error = "Error in processing the sale. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Sale</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .main {
            max-width: 500px;
            margin: auto;
            padding: 20px;
        }
        label, input, select {
            display: block;
            margin-top: 10px;
            width: 100%;
        }
        button {
            padding: 10px;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-dashboard {
            display: inline-block;
            margin-top: 20px;
            padding: 10px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
        }
        .error {
            color: red;
            margin-top: 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="main">
        <h2>New Sale</h2>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Customer Name:</label>
            <input type="text" name="customer_name" required>

            <label>Select Medicine:</label>
            <select name="medicine_id" required>
                <option value="">--Select Medicine--</option>
                <?php
                $meds = $conn->query("SELECT * FROM medicines WHERE quantity > 0");
                while ($row = $meds->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']} ({$row['quantity']} in stock)</option>";
                }
                ?>
            </select>

            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" required>

            <button type="submit">Complete Sale</button>
        </form>

        <a href="../dashboard.php" class="btn-dashboard">🏠 Go to Dashboard</a>

</body>
</html>
