<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$message = "";

if(isset($_POST['add_system'])){

    $lab_name = $_POST['lab_name'];
    $pc_number = $_POST['pc_number'];
    $status = $_POST['status'];

    $sql = "INSERT INTO systems(lab_name,pc_number,status)
            VALUES('$lab_name','$pc_number','$status')";

    if(mysqli_query($conn,$sql)){
        $message = "System Added Successfully";
    }else{
        $message = "Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Systems</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Manage Systems</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<select name="lab_name" required>

<option value="">Select Lab</option>

<?php

$query = "SELECT * FROM labs";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<option>
<?php echo $row['lab_name']; ?>
</option>

<?php } ?>

</select>

<input type="text" name="pc_number"
placeholder="Enter PC Number" required>

<select name="status" required>
    <option value="">Select Status</option>
    <option>Working</option>
    <option>Keyboard Issue</option>
    <option>Mouse Issue</option>
    <option>Under Repair</option>
</select>

<button type="submit" name="add_system">
Add System
</button>
<h2>All Systems</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Lab</th>
    <th>PC Number</th>
    <th>Status</th>
</tr>

<?php

$system_query = "SELECT * FROM systems";
$system_result = mysqli_query($conn,$system_query);

while($system = mysqli_fetch_assoc($system_result)){
?>

<tr>

<td><?php echo $system['lab_name']; ?></td>

<td><?php echo $system['pc_number']; ?></td>

<td>

<?php

if($system['status']=="Working"){
    echo "🟢 Working";
}
elseif($system['status']=="Under Repair"){
    echo "🟡 Under Repair";
}
else{
    echo "🔴 ".$system['status'];
}

?>

</td>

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