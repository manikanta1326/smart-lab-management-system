<?php
session_start();
include 'includes/db.php';

$message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        if($row['role']=="admin"){
            header("Location: admin/admin_dashboard.php");
        }
        elseif($row['role']=="faculty"){
            header("Location: faculty_dashboard.php");
        }
        else{
            header("Location: dashboard.php");
        }

    }else{
        $message = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="auth-box">

<h2>Login</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>