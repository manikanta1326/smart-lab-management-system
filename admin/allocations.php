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
    <title>Lab Allocations</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Lab Allocations</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Branch</th>
    <th>Year</th>
    <th>Section</th>
    <th>Lab</th>
    <th>Date</th>
    <th>Time Slot</th>
    <th>Faculty</th>
</tr>

<?php

$query = "SELECT * FROM lab_allocations";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['branch']; ?></td>

<td><?php echo $row['year']; ?></td>

<td><?php echo $row['section']; ?></td>

<td><?php echo $row['lab_name']; ?></td>

<td><?php echo $row['allocation_date']; ?></td>

<td><?php echo $row['time_slot']; ?></td>

<td><?php echo $row['faculty_name']; ?></td>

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