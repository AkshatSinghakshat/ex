<?php

include("database.php");
$student_result = $conn->query("SELECT COUNT(*) AS total_students FROM registration where role= 'student'");
$student_row = $student_result->fetch_assoc();
$total_students = $student_row['total_students'];
$teacher_result = $conn->query("SELECT COUNT(*) AS total_teacher FROM registration where role='teacher'");
$teacher_row = $teacher_result->fetch_assoc();
$total_teacher = $teacher_row['total_teacher'];

// echo $total_students;

?>