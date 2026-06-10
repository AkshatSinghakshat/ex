<?php
session_start(); 

include("database.php");

// Get data from form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$phone    = mysqli_real_escape_string($conn, $_POST['phone']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$type     = mysqli_real_escape_string($conn, $_POST['type']);


$type = mysqli_real_escape_string($conn, $_POST['type']);
// print_r($type);die;


// Query to check if user exists
$sql = "SELECT * FROM registration WHERE Name = '$username' AND email = '$email' AND phone = '$phone' AND password = '$password' AND role = '$type'";
$result = mysqli_query($conn, $sql);
// print_r($result);die;
// Check result
if (mysqli_num_rows($result) >= 1) {
    
    $user = mysqli_fetch_assoc($result);
    die(var_dump($user));
    $_SESSION['username'] = $user['name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['phone'] = $user['phone'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['loggedin'] = true;
    
    if($user['role'] == 'teacher'){

       header("Location: ../frontend/teacher_dashboard.php");
    } else{
        header("Location: ../frontend/student_dashboard.php");
    }
    // echo 'hello2';
    // die();
    exit();
} else {
    echo "<script>alert('Invalid username or password'); window.location.href='../frontend/login.php';</script>";
    exit();
}

mysqli_close($conn);
?>
