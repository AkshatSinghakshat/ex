<?php
include("database.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM registration WHERE id = $id and role='student'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo "Student not found!";
        exit;
    }

    if (isset($_POST['update'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $updateQuery = "UPDATE registration SET name = '$name', email = '$email', phone = '$phone' WHERE id = $id";
        if (mysqli_query($conn, $updateQuery)) {
            header("Location: student_table2.php");
            exit;
        } else {
            echo "Update failed: " . mysqli_error($conn);
        }
    }
} else {
    echo "No ID provided.";
    exit;
}
?>