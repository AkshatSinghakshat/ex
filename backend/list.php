      <?php
      
        include("database.php");

        $sql = "SELECT id, Full_name, Date_of_Birth, phone_no FROM registration";
        $result = $conn->query($sql);
    
       
        $rows = ""; // Store all rows here

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc())
         {
                $rows .= "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['phone']}</td>
                              <td>{$row['email']}</td>
                             </tr>";
            }
        } else {
            $rows = "<tr><td colspan='5'>No data found</td></tr>";
        }
        
        echo $rows;

        $conn->close();
      ?>

