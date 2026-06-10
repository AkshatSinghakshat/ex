<?php
include("database.php");
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Assume you are passing student ID from URL: profile.php?id=1
$student_id = $_GET['id'];

$sql = "SELECT * FROM registration WHERE id = $student_id and role='student'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $student = $result->fetch_assoc();
} else {
  echo "Student not found.";
  exit;
}
?>
