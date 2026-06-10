<?php
include ("database.php");

$student_name = $_POST['student_name'];
$status = $_POST['status'];
$date = date("Y-m-d");

$sql = "INSERT INTO attendance (student_name, date, status) VALUES ('$student_name', '$date', '$status')";

if ($conn->query($sql) === TRUE) {
    echo "Attendance marked successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
