<?php
include("database.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $deleteQuery = "DELETE FROM registration WHERE id = $id ";
    $result = mysqli_query($conn, $deleteQuery);

    if ($result) {
        header("Location: ../frontend/teacher_table.php");
        
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "No teacher ID provided.";
}
?>
