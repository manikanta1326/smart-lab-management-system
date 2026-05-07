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
    <title>Available Labs</title>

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
        background:#28a745;
        color:white;
    }

    .book-btn{
        padding:8px 15px;
        background:#007bff;
        color:white;
        text-decoration:none;
        border-radius:5px;
    }

    </style>

</head>
<body>

<div class="container" style="width:90%;">

<h2>Available Labs</h2>

<table>

<tr>
    <th>Lab Name</th>
    <th>Total Systems</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

$query = "SELECT * FROM labs";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['lab_name']; ?></td>

<td><?php echo $row['total_systems']; ?></td>

<td>

<?php

if($row['status']=="Available"){
    echo "🟢 Available";
}
else{
    echo "🟡 Under Maintenance";
}

?>

</td>

<td>

<?php

if($row['status']=="Available"){
?>

<a class="book-btn"
href="booking.php">
Book Lab
</a>

<?php
}
else{
    echo "Not Available";
}

?>

</td>

</tr>

<?php
}
}
else{
?>

<tr>
<td colspan="4">
No Labs Found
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