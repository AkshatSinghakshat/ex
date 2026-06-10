<?php
include("database.php"); // Include the database connection

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the form
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "INSERT INTO registration (name, email, phone,password,role) VALUES ('$name', '$email', '$phone','password','teacher')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../frontend/teacher_table.php");
    exit(); 
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
