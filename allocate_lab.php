<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$message = "";

if(isset($_POST['allocate'])){

    $branch = $_POST['branch'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $allocation_date = $_POST['allocation_date'];
    $time_slot = $_POST['time_slot'];

    $faculty_name = $_SESSION['user'];

    // Find available lab

    $lab_query = "SELECT * FROM labs
                  WHERE status='Available'
                  LIMIT 1";

    $lab_result = mysqli_query($conn,$lab_query);

    if(mysqli_num_rows($lab_result)>0){

        $lab_row = mysqli_fetch_assoc($lab_result);

        $lab_name = $lab_row['lab_name'];

        // Check conflict

        $check = "SELECT * FROM lab_allocations
                  WHERE lab_name='$lab_name'
                  AND allocation_date='$allocation_date'
                  AND time_slot='$time_slot'";

        $check_result = mysqli_query($conn,$check);

        if(mysqli_num_rows($check_result)>0){

            $message = "Lab Already Allocated";

        }else{

            $insert = "INSERT INTO lab_allocations
            (branch,year,section,lab_name,
            allocation_date,time_slot,faculty_name)

            VALUES

            ('$branch','$year','$section',
            '$lab_name','$allocation_date',
            '$time_slot','$faculty_name')";

            if(mysqli_query($conn,$insert)){
                $message = "Lab Allocated Successfully";
            }else{
                $message = "Allocation Failed";
            }
        }

    }else{
        $message = "No Labs Available";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Allocate Lab</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Allocate Lab</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<select name="branch" required>
    <option value="">Select Branch</option>
    <option>CSE</option>
    <option>ECE</option>
    <option>EEE</option>
    <option>MECH</option>
    <option>CIVIL</option>
</select>

<select name="year" required>
    <option value="">Select Year</option>
    <option>1st Year</option>
    <option>2nd Year</option>
    <option>3rd Year</option>
    <option>4th Year</option>
</select>

<select name="section" required>
    <option value="">Select Section</option>
    <option>A</option>
    <option>B</option>
    <option>C</option>
</select>

<input type="date" name="allocation_date" required>

<select name="time_slot" required>
    <option value="">Select Time Slot</option>
    <option>9 AM - 11 AM</option>
    <option>11 AM - 1 PM</option>
    <option>2 PM - 4 PM</option>
</select>

<button type="submit" name="allocate">
Allocate Lab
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