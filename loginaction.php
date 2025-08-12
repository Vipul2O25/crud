<?php 
session_start();
include 'db.php';

$name  = $_POST['name'];   // ✅ Get name from form
$email = $_POST['email'];
$pass  = $_POST['password'];
$confpass = $_POST['cnfpassword'];
$role  = $_POST['role'];

// Store in session
$_SESSION['email'] = $email;
$_SESSION['name']  = $name;
$_SESSION['role'] = $role;

if ($pass === $confpass) {
    if ($email == "admin@gmail.com" && $pass == "admin" && $role == "admin") {
        header("Location: admin.php");
        exit();
    } else {
        header("Location: userdashboard.php");
        exit();
    }
} else {
    echo "Passwords do not match.";
}
?>
