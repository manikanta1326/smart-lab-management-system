<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

if(isset($_GET['resolve'])){

    $id = $_GET['resolve'];

    mysqli_query($conn,
    "UPDATE issues
     SET status='Resolved'
     WHERE id='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Complaints</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Student</th>
    <th>Lab</th>
    <th>PC</th>
    <th>Issue</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

$query = "SELECT * FROM issues";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['lab_name']; ?></td>

<td><?php echo $row['pc_number']; ?></td>

<td><?php echo $row['issue_text']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="?resolve=<?php echo $row['id']; ?>">
Resolve
</a>

</td>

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