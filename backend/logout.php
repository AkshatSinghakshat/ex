<?php
session_start();        // Clear all session variables
$res= session_destroy();

// echo 'session destroyed successfully';
    header("Location: ../frontend/student_login.php ");

?>
