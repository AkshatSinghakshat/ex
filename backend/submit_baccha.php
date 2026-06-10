<?php
// Include the database connection
include("database.php"); // Corrected the missing semicolon

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// File upload directory
$upload_dir = "uploads/";

// Initialize file paths
$student_image = $aadhaar_image = $birth_certificate = $affidavit = "";

// Check if form is submitted and handle the file uploads
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $class = $_POST['class'];
    $study_year_of_veda = $_POST['study_year_of_veda'];
    $roll_no = $_POST['roll_no'];
    $phone = $_POST['phone'];
    $aadhaar_number = $_POST['aadhaar_number'];
    $village = $_POST['village'];
    $city = $_POST['city'];
    $post_office = $_POST['post_office'];
    $district = $_POST['district'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    // Handle file uploads and get file paths
    if (isset($_FILES['student_image']) && $_FILES['student_image']['error'] == 0) {
        $student_image = $upload_dir . basename($_FILES['student_image']['name']);
        move_uploaded_file($_FILES['student_image']['tmp_name'], $student_image);
    }

    if (isset($_FILES['aadhaar_image']) && $_FILES['aadhaar_image']['error'] == 0) {
        $aadhaar_image = $upload_dir . basename($_FILES['aadhaar_image']['name']);
        move_uploaded_file($_FILES['aadhaar_image']['tmp_name'], $aadhaar_image);
    }

    if (isset($_FILES['birth_certificate']) && $_FILES['birth_certificate']['error'] == 0) {
        $birth_certificate = $upload_dir . basename($_FILES['birth_certificate']['name']);
        move_uploaded_file($_FILES['birth_certificate']['tmp_name'], $birth_certificate);
    }

    if (isset($_FILES['affidavit']) && $_FILES['affidavit']['error'] == 0) {
        $affidavit = $upload_dir . basename($_FILES['affidavit']['name']);
        move_uploaded_file($_FILES['affidavit']['tmp_name'], $affidavit);
    }

    // SQL query to insert the data into the database
    $sql = "INSERT INTO student_information (name, father_name, mother_name, class, study_year_of_veda, roll_no, phone, aadhaar_number, student_image, aadhaar_image, birth_certificate, affidavit, village, city, post_office, district, state, pincode) 
            VALUES ('$name', '$father_name', '$mother_name', '$class', '$study_year_of_veda', '$roll_no', '$phone', '$aadhaar_number', '$student_image', '$aadhaar_image', '$birth_certificate', '$affidavit', '$village', '$city', '$post_office', '$district', '$state', '$pincode')";

    // Execute the query and check if successful
    if ($conn->query($sql) === TRUE) {
        echo "Record submitted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>
