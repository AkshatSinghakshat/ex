<?php
include("database.php"); 
$query = "SELECT * FROM registration where role='teacher'";
$result = mysqli_query($conn, $query);
//print_r($result);die;
while($row = mysqli_fetch_assoc($result)) {
  echo "<tr>";
  echo "<td data-label='ID'>" . $row['id'] . "</td>";
  echo "<td data-label='Name'>" . $row['name'] . "</td>";
  echo "<td data-label='Email'>" . $row['email'] . "</td>";
  echo "<td data-label='Phone'>" . $row['phone'] . "</td>";
  echo "<td data-label='Action'>
            <a href='update_teacher.php?id=" . $row['id'] . "'>
            <button class='view-btn'>Update</button>
          </a>
          <a href='../backend/delete_teacher.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this teacher?');\">
            <button class='view-btn'>Delete</button>
          </a>
          <a href='teacher_profile.php?id=" . $row['id'] . "'>
          <button class='view-btn'>View</button>
          </a>
          <a href='teacher_profile.php?id=" . $row['id'] . "'>
          <button class='view-btn'>send message</button>
          </a>
        </td>";
         
}
// print($row);
?>