<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">
<div class="navbar">
    <h2>Smart Lab Management System</h2>
</div>

<h1>Welcome Faculty</h1>
<h2><?php echo $_SESSION['user']; ?></h2>

<div class="cards">

<div class="card">
<h3>Allocate Lab</h3>
<a href="allocate_lab.php" class="btn">
Open
</a>
</div>

<div class="card">
<h3>Check Labs</h3>
<a href="available_labs.php" class="btn">
Open
</a>
</div>

<div class="card">
<h3>Logout</h3>
<a href="logout.php" class="btn">
Logout
</a>
</div>

</div>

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