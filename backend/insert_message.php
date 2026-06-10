<?php
session_start(); 
include("database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['message'])) {
    
    // Get form data
    $message = $_POST['message'];
    $student_id = $_POST['student_id'];
    $teacher_id = $_SESSION['id'];
    $query = "INSERT INTO message (teacher_id, student_id, message) 
              VALUES (' $teacher_id', '$student_id', '$message')";

    if (mysqli_query($conn, $query)) {
        // Redirect on success
        header("Location: ../frontend/message_sent.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Invalid request or missing data.";
}

mysqli_close($conn);
?> 