<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bookings</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>All Bookings</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Student</th>
    <th>Lab</th>
    <th>PC</th>
    <th>Date</th>
    <th>Time</th>
</tr>

<?php

$query = "SELECT * FROM bookings";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['lab_name']; ?></td>

<td><?php echo $row['pc_number']; ?></td>

<td><?php echo $row['booking_date']; ?></td>

<td><?php echo $row['booking_time']; ?></td>

</tr>

<?php } ?>

</table>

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