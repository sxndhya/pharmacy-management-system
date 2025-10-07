<?php
session_start();
session_destroy();
header("Location: ../index.php"); // Go one level up to the root
exit();
?>
