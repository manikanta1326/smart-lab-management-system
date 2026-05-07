<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$message = "";

if(isset($_POST['book'])){

    $student_name = $_SESSION['user'];

    $lab_name = $_POST['lab_name'];
    $pc_number = $_POST['pc_number'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    // Check already booked

    $check = "SELECT * FROM bookings
              WHERE pc_number='$pc_number'
              AND booking_date='$booking_date'
              AND booking_time='$booking_time'";

    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result)>0){

        $message = "System Already Booked";

    }else{

        $sql = "INSERT INTO bookings
                (student_name,lab_name,
                pc_number,booking_date,
                booking_time)

                VALUES

                ('$student_name','$lab_name',
                '$pc_number','$booking_date',
                '$booking_time')";

        if(mysqli_query($conn,$sql)){
            $message = "Booking Successful";
        }else{
            $message = "Booking Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Book Lab System</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<select name="lab_name" required>

<option value="">--Please Select the Lab--</option>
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
$lab_result = mysqli_query($conn,$query);

while($lab = mysqli_fetch_assoc($lab_result)){
?>

<option>
<?php echo $lab['lab_name']; ?>
</option>

<?php } ?>

</select>

<input type="text" name="pc_number"
placeholder="PC Number" required>

<input type="date" name="booking_date" required>

<select name="booking_time" required>
    <option value="">Select Time</option>
    <option>9 AM - 11 AM</option>
    <option>11 AM - 1 PM</option>
    <option>2 PM - 4 PM</option>
</select>

<button type="submit" name="book">
Book System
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