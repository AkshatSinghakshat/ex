<?php
include("../backend/database.php");

$sender_role = 'teacher';
$sender_name = 'TeacherName'; // Session ya manually
$receiver_name = $_POST['receiver_name'];
$message = $_POST['message'];

$sql = "INSERT INTO messages (sender_role, sender_name, receiver_name, message) 
        VALUES ('$sender_role', '$sender_name', '$receiver_name', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "Message sent successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
