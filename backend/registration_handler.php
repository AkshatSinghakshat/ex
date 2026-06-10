<?php
include("database.php");
//print_r($_REQUEST);die;
$name = $_REQUEST["name"];
$phone = $_REQUEST["phone"];
$password = $_REQUEST["password"];
$email = $_REQUEST["email"];
$role = $_REQUEST["role"];

// die(var_dump($_REQUEST));

// Check if phone number already exists
$stmt = $conn->prepare("SELECT * FROM registration WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
//print("$result");

if ($result->num_rows == 0) {
    // Insert new record
    $stmt = $conn->prepare("INSERT INTO registration (Name,phone, password,email, role) VALUES (?, ?, ?, ?,?)");
    $stmt->bind_param("sisss", $name,$phone, $password,$email, $role);
  


    if ($stmt->execute()) {
       header("Location: ../frontend/Registration_Successful.php");
      exit();
      //echo "New record created successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Already exists";
    header("refresh:2;url=../frontend/student_login.php");
}

$stmt->close();
$conn->close();

?>


