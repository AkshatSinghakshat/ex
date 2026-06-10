<?php
include("database.php"); 

$query = "SELECT * FROM registration where role='student'";
$result = mysqli_query($conn, $query);

$output = "";

while($row = mysqli_fetch_assoc($result)) {
  $output .= "<tr>";
  $output .= "<td data-label='ID'>" . $row['id'] . "</td>";
  $output .= "<td data-label='Name'>" . $row['name'] . "</td>";
  $output .= "<td data-label='Email'>" . $row['email'] . "</td>";
  $output .= "<td data-label='Phone'>" . $row['phone'] . "</td>";
  $output .= "<td data-label='Action'>
                <a href='update_student.php?id=" . $row['id'] . "'>
                  <button class='view-btn'>Update</button>
                </a>
                <a href='../backend/delete_student.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this student?');\">
                  <button class='view-btn'>Delete</button>
                </a>
                <a href='student_profile2.php?id=" . $row['id'] . "'>
                  <button class='view-btn'>View</button>
                </a>
               
                <a href='../frontend/send_message.php?id=" . $row['id'] . "'>
                  <button class='view-btn'>Send Message</button>
                </a>
              </td>";
  $output .= "</tr>";
}


?>
