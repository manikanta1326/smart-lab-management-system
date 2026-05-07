<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$message = "";

if(isset($_POST['add_lab'])){

    $lab_name = $_POST['lab_name'];
    $total_systems = $_POST['total_systems'];
    $status = $_POST['status'];

    $sql = "INSERT INTO labs(lab_name,total_systems,status)
            VALUES('$lab_name','$total_systems','$status')";

    if(mysqli_query($conn,$sql)){
        $message = "Lab Added Successfully";
    }else{
        $message = "Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Labs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Manage Labs</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="lab_name"
placeholder="Enter Lab Name" required>

<input type="number" name="total_systems"
placeholder="Total Systems" required>

<select name="status" required>
    <option value="">Select Status</option>
    <option value="Available">Available</option>
    <option value="Under Maintenance">Under Maintenance</option>
</select>

<button type="submit" name="add_lab">
Add Lab
</button>
<h2>All Labs</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Lab Name</th>
    <th>Total Systems</th>
    <th>Status</th>
</tr>

<?php

$query = "SELECT * FROM labs";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['lab_name']; ?></td>
    <td><?php echo $row['total_systems']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>
</form>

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

