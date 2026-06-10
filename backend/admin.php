<?php
session_start(); 

include("database.php");

// Get data from form
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$type = mysqli_real_escape_string($conn, $_POST['type']);
// print_r($type);die;


// Query to check if user exists
$sql = "SELECT * FROM registration WHERE Name = '$username' AND password = '$password' AND role = '$type'";
$result = mysqli_query($conn, $sql);
// print_r($result);die;
// Check result
if (mysqli_num_rows($result) == 1) {
    
    $user = mysqli_fetch_assoc($result);
   // die(var_dump($user));
    $_SESSION['id'] = $user['id'];
    $_SESSION['username'] = $user['name'];
      $_SESSION['email'] = $user['email'];
    $_SESSION['phone'] = $user['phone'];
      $_SESSION['role'] = $user['role'];
    $_SESSION['loggedin'] = true;
    
    if ($user['role'] == 'teacher') {
        header("Location: ../frontend/teacher_dashboard.php");
    } elseif ($user['role'] == 'admin') {
        header("Location: ../frontend/admin_dashboard.php");
    } elseif ($user['role'] == 'student') {
        header("Location: ../frontend/student_dashboard.php");
    }
     //echo 'hello2';
    // die();
    // exit();
} else {
    $_SESSION['error'] = "Invalid username or password";
header("Location: ../frontend/login.php");
exit();

}

mysqli_close($conn);
?>
