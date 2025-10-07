<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pharmacy Management System</title>
    <!-- Link to your external CSS -->
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <!-- Optional: You can add a visible GIF if you want it in the content, too -->
    <!-- <img src="assets/images/phg.gif" alt="Pharmacy GIF" class="gif"> -->

    <h1>Welcome to Pharmacy Management System</h1>

    <form action="auth/login.php" method="get" style="display: inline;">
        <button class="btn login-btn" type="submit">Login</button>
    </form>

    <form action="auth/register.php" method="get" style="display: inline;">
        <button class="btn register-btn" type="submit">Register</button>
    </form>

</body>
</html>
