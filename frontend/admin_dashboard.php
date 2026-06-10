<?php
include("../backend/admin_record.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f8;
    }

    .dashboard {
      display: flex;
      flex-direction: column;
      height: 100vh;
    }

    .header {
      background-color: #2c3e50;
      color: white;
      padding: 30px 30px;
      text-align: center;
      height: 130px;
    
    }

    .header h1 {
      font-size: 34px;
      white-space: nowrap; /* Prevent line break */
    }

    .main-area {
      display: flex;
      flex: 1;
    }

    .sidebar {
      background-color: #2c3e50;
      color: white;
      padding: 20px;
      width: 300px;
    }

    .sidebar h2 {
      margin-bottom: 30px;
    }

    .sidebar ul {
      list-style: none;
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

    .main-content {
      flex-grow: 1;
      padding: 30px;
    }

    .cards {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 20px;
      width: 200px;
    }

    .card h3 {
      margin-bottom: 10px;
      color: #34495e;
    }

    .card p {
      font-size: 24px;
      color: #2c3e50;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <div class="header">
      <h1>Adi Shankar SansthanVaidik Vidya</h1>
    </div>

    <div class="main-area">
      <aside class="sidebar">
        <ul>
      <h2>Admin</h2>
                <li><a href="teacher_table.php">Teacher</a></li> <!-- Link to Teacher Table -->
          <li><a href="student_table.php">Student</a></li> <!-- Link to Student Table -->
           <li><a href="baccha.php">baccha</a></li>
          <li><a href="home.php">Logout</a></li>
        </ul>
      </aside>

      <main class="main-content">
        <section class="cards">
          <div class="card">
            <h3>Total Teacher</h3>
            <p><?php echo $total_teacher; ?></p>
          </div>
          <div class="card">
            <h3>Total Student</h3>
            <p><?php echo $total_students; ?></p>
            

          </div>  
          <div class="card">
            <h3>Send Information</h3>
            <p>To Students</p>
          </div>
          <div class="card">
            <h3>Send Information</h3>
            <p>To Teachers</p>
          </div>
        </section>
      </main>
    </div>
  </div>
</body>
</html>
