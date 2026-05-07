<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$message = "";

if(isset($_POST['report'])){

    $student_name = $_SESSION['user'];

    $lab_name = $_POST['lab_name'];
    $pc_number = $_POST['pc_number'];
    $issue_text = $_POST['issue_text'];

    $status = "Pending";

    $sql = "INSERT INTO issues
            (student_name,lab_name,
            pc_number,issue_text,status)

            VALUES

            ('$student_name','$lab_name',
            '$pc_number','$issue_text','$status')";

    if(mysqli_query($conn,$sql)){
        $message = "Issue Reported Successfully";
    }else{
        $message = "Failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Issue</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Report Issue</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<select name="lab_name" required>

<option value="">--Please choose an option--</option>
    <option value="1">Lab 1</option>
    <option value="2">Lab 2</option>
    <option value="3">Lab 3</option>
    <option value="4">Lab 4</option>
    <option value="5">Lab 5</option>
    <option value="6">Lab 6</option>
    <option value="7">Lab 7</option>
    <option value="8">Lab 8</option>
    <option value="9">Lab 9</option>
    <option value="10">Lab 10</option>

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
placeholder="PC Number" required>

<textarea name="issue_text"
placeholder="Describe Issue" required>
</textarea>

<button type="submit" name="report">
Submit Issue
</button>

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