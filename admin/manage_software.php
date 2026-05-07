<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
}

$message = "";

if(isset($_POST['add_software'])){

    $lab_name = $_POST['lab_name'];
    $software_name = $_POST['software_name'];
    $version = $_POST['version'];

    $sql = "INSERT INTO software
            (lab_name,software_name,version)

            VALUES

            ('$lab_name','$software_name','$version')";

    if(mysqli_query($conn,$sql)){
        $message = "Software Added";
    }else{
        $message = "Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Software</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h2>Manage Software</h2>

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

<input type="text" name="software_name"
placeholder="Software Name" required>

<input type="text" name="version"
placeholder="Version" required>

<button type="submit" name="add_software">
Add Software
</button>
<h2>Software List</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Lab</th>
    <th>Software</th>
    <th>Version</th>
</tr>

<?php

$software_query = "SELECT * FROM software";
$software_result = mysqli_query($conn,$software_query);

while($software = mysqli_fetch_assoc($software_result)){
?>

<tr>

<td><?php echo $software['lab_name']; ?></td>

<td><?php echo $software['software_name']; ?></td>

<td><?php echo $software['version']; ?></td>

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