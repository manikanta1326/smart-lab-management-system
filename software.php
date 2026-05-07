<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Software Inventory</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
        background:white;
    }

    th,td{
        border:1px solid #ccc;
        padding:12px;
        text-align:center;
    }

    th{
        background:#007bff;
        color:white;
    }

    </style>

</head>
<body>

<div class="container" style="width:90%;">

<h2>Software Inventory</h2>

<table>

<tr>
    <th>Lab Name</th>
    <th>Software</th>
    <th>Version</th>
</tr>

<?php

$query = "SELECT * FROM software";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['lab_name']; ?></td>

<td><?php echo $row['software_name']; ?></td>

<td><?php echo $row['version']; ?></td>

</tr>

<?php
}
}
else{
?>

<tr>
<td colspan="3">
No Software Data Found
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