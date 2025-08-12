<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['id'], $_POST['email'])) {
    $conn = mysqli_connect("localhost", "root", "", "interview");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $id = intval($_POST['id']); 
    $newEmail = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE users SET email = '$newEmail' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: admin.php?msg=" . urlencode("Email updated successfully"));
        exit();
    } else {
        $error = mysqli_error($conn);
        mysqli_close($conn);
        header("Location: admin.php?msg=" . urlencode("Error updating email: $error"));
        exit();
    }
} else {
    header("Location: admin.php?msg=" . urlencode("Invalid request"));
    exit();
}
?>
