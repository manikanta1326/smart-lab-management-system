<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$total_labs =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM labs"));

$total_systems =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM systems"));

$total_bookings =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM bookings"));

$total_issues =
mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM issues"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Analytics Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="dashboard-container">

<h1>Analytics Dashboard</h1>

<div class="cards">

<div class="card">
<h2>Total Labs</h2>
<h1><?php echo $total_labs; ?></h1>
</div>

<div class="card">
<h2>Total Systems</h2>
<h1><?php echo $total_systems; ?></h1>
</div>

<div class="card">
<h2>Total Bookings</h2>
<h1><?php echo $total_bookings; ?></h1>
</div>

<div class="card">
<h2>Total Complaints</h2>
<h1><?php echo $total_issues; ?></h1>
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