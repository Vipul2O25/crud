<?php
session_start(); 
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

echo "<h4>Welcome, " . htmlspecialchars($_SESSION['email']) . "</h4>";
echo "<h4>Welcome, " . htmlspecialchars($_SESSION['name']) . "</h4>";




?>


<a href="logout.php">logout</a>