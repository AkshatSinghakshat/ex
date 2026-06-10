<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard | Adi Shankar Vaidik Vidya Sansthan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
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

        .card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            cursor: pointer;
        }

        .card:hover {
            background-color: #e8f5e9;
            transform: scale(1.02);
        }

        .card h3 {
            color: #4CAF50;
        }
    </style>
</head>
<body>

<header>
<div class="header">
      <h1>Adi Shankar SansthanVaidik Vidya</h1>
      <p> Teacher Dashboard</p>

    </div>
</header>

<div class="dashboard">
    <div class="card" onclick="location.href='student_table2.php'">
        <h3>📋 Student List</h3>
        <p>View & manage student details</p>
    </div>

    <div class="card" onclick="location.href='attendance_form.php'">
        <h3>🗓 Attendance</h3>
        <p>Mark & track attendance</p>
    </div>
    <div class="card" onclick="location.href='edit_teacher.php'">
        <h3>👤 Profile</h3>
        <p>Update teacher profile</p>
    </div>

    <div class="card" onclick="location.href='home.php'">
        <h3>🚪 Logout</h3>
        <p>Logout from dashboard</p>
    </div>
</div>

</body>
</html>
