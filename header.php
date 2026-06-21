<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Result Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo">URMS</div>
        <nav class="nav-links">
            <?php if(isset($_SESSION['student_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['student_id']) ?>)</a>
            <?php else: ?>
                <a href="index.php">Student Login</a>
                <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
        </nav>
    </header>
    <div class="container">
