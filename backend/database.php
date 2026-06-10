<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ex";
//print($dbname);die;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// echo '<pre>';
// print_r($conn);die;
// Check connection
if ($conn->connect_error){
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
