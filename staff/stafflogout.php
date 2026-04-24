<?php
session_start(); // Start the session

// Perform your logout logic, e.g., destroying the session
session_destroy(); // Destroy the session

// Redirect to home.php
header("Location: ../home/homep.php");
exit(); // Exit to ensure no further code is executed
?>
