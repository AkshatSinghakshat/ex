<?php include("../backend/student_record2.php"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      display: flex;
    }
    #addBtn {
    background-color:#1abc9c;
      color: white;
      padding: 10px 30px;
      border-radius: 8px;
      display: inline-block;
      text-align: center;
      cursor: pointer;
      font-weight: bold;
    }

    .sidebar {
      width: 200px;
      background-color: #2c3e50;
      color: white;
      height: 100vh;
      padding: 20px;
      position: fixed;
      left: 0;
      top: 0;
      flex-shrink: 0;
    }

    .sidebar h2 {
      margin-bottom: 30px;
      font-size: 22px;
      text-align: center;
    }

    .sidebar ul {
      list-style: none;
      padding-left: 0;
    }

    .sidebar ul li {
      margin: 20px 0;
    }

    .sidebar ul li a {
      text-decoration: none;
      color: white;
      font-weight: 500;
      transition: color 0.3s;
    }

    .sidebar ul li a:hover {
      color: #1abc9c;
    }

    .main-area {
      margin-left: 200px;
      width: calc(100% - 200px);
    }

    .header {
      background-color: #2c3e50;
      color: white;
      padding: 30px 30px;
      text-align: center;
    }

    .content {
      padding: 40px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #2c3e50;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }
    a {
      text-decoration: none;
    }
    .view-btn {
      padding: 8px 16px;
      background-color: #1abc9c;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      text-decoration: none;

    }
    .view-btn {
      padding: 8px 16px;
      background-color: #1abc9c;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .view-btn:hover {
      background-color: #16a085;
    }
   
    @media (max-width: 768px) {
      .sidebar {
        position: fixed;
        width: 160px;
        height: 100vh;
        z-index: 1000;
      }

      .main-area {
        margin-left: 160px;
        width: calc(100% - 160px);
      }

.button:hover {
  background-color: #45a049;
}


      table, thead, tbody, th, td, tr {
        display: block;
      }

      td {
        padding: 10px;
        border: none;
        position: relative;
        padding-left: 50%;
      }

      td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        font-weight: bold;
      }

      th {
        display: none;
      }

      .view-btn {
        width: 100%;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
   
    <ul>
      <li><a href="admin_dashboard.php">Dashboard</a></li> <!-- Link to Admin Dashboard -->
    <li><a href="student_table.php">student</a></li>
    <li><a href="teacher_table.php">teacher</a></li>
    <li><a href="home.php">Logout</a></li>
    

    </ul>
  </div>

  <!-- Main Area -->
  <div class="main-area">
    <div class="header">
      <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
    </div>
    <div class="content">

      <h2>Student Information</h2>
      <a href="add_student.php" id="addBtn">+ Add Student</a>


      <table>

        <thead>
        

          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>action</th>

          
          </tr>
        </thead>
        <tbody>
        <?php include("../backend/student_record2.php"); ?>
        <?php echo $output; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>