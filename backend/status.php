<?php
      
      include("database.php");

      $sql = "SELECT id, name,phone,email, FROM registration";
      $result = $conn->query($sql);
  
     
      $rows = ""; // Store all rows here

      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $rows .= "<tr>
                          <td>{$row['id']}</td>
                          <td>{$row['name']}</td>
                          <td>{$row['email']}</td>
                          <td>{$row['phone']}</td>
                           </tr>";
          }
      } else {
          $rows = "<tr><td colspan='5'>No data found</td></tr>";
      }
      
      echo $rows;

      $conn->close();
    ?>

