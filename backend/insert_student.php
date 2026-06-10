<?php
include("database.php"); // Include the database connection

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the form
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
// print_r("$phone");
// print_r("$email");
// print_r("$name");die;
// SQL query to insert data into the student table
$sql = "INSERT INTO registration (name, email, phone,password,role) VALUES ('$name', '$email', '$phone','password','student')";
// print_r($sql);die;
if ($conn->query($sql) === TRUE) {
    // Data inserted successfully, redirect to student_table.php
    header("Location: ../frontend/student_table2.php");
    exit(); // Ensure no further code is executed
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
