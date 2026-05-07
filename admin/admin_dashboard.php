<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
<div class="navbar">
    <h2>Smart Lab Management System</h2>
</div>
<h2>Welcome Admin</h2>

<h3><?php echo $_SESSION['user']; ?></h3>

<a href="manage_labs.php" class="btn">Manage Labs</a>

<a href="manage_systems.php" class="btn">Manage Systems</a>

<a href="complaints.php" class="btn">Complaints</a>

<a href="allocations.php" class="btn">View Allocations</a>

<a href="analytics.php" class="btn">Analytics</a>

<a href="manage_software.php" class="btn">Manage Software</a>

<a href="bookings.php" class="btn">Bookings</a>

<a href="../logout.php" class="btn">Logout</a>

</div>
<div class="footer">
    <p>
        Smart Lab Allocation & Management System
    </p>

    <p>
        Developed by Manu
    </p>
</div>
</body>
</html>