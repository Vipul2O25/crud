<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'], $_GET['email'])) {
    header("Location: admin.php?msg=Invalid+request");
    exit();
}

$id = intval($_GET['id']);
$currentEmail = htmlspecialchars($_GET['email']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Update User Email</h4>
        </div>
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="mb-3">
                    <label for="email" class="form-label">New Email</label>
                    <input type="email" name="email" id="email" 
                           class="form-control" 
                           value="<?php echo $currentEmail; ?>" 
                           required>
                </div>
                <button type="submit" class="btn btn-success">Update</button>
                <a href="admin.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
