<?php 
session_start(); 
include("../backend/database.php");
if (!isset($_GET['id']) && isset($_SESSION['id'])) {
    // Redirect to same page with ID in URL
    $id = $_SESSION['id'];
    header("Location: student_dashboard.php?id=$id");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Dashboard - Adi Shankar Vaidik Vidya Sansthan</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #edf2f7;
      color: #2d3748;
    }

    .header {
      background: #2d3748;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .header-title h1 {
      margin: 0;
      font-size: 24px;
    }

    .header-title p {
      margin: 5px 0 0;
      font-size: 14px;
      color: #cbd5e0;
    }

    .logout-button {
      background: #e53e3e;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .logout-button:hover {
      background: #c53030;
    }

    .container {
      padding: 40px 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      max-width: 1200px;
      margin: auto;
    }

    .card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h2 {
      margin-top: 0;
      color: #2b6cb0;
      font-size: 20px;
      margin-bottom: 15px;
    }

    ul {
      padding-left: 20px;
      margin: 0;
    }

    ul li {
      margin-bottom: 8px;
    }

    a {
      color: #3182ce;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .button {
      background: #4a90e2;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5px;
      margin-top: 10px;
      cursor: pointer;
      font-size: 14px;
    }

    .button:hover {
      background: #357ABD;
    }
    .home-button {
  background: #38a169;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  cursor: pointer;
  margin-right: 10px;
  transition: background 0.3s ease;
}

.home-button:hover {
  background: #2f855a;
}
  </style>
</head>
<body>

  <div class="header">
    <div class="header-title">
      <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
      <p>Student Dashboard</p>
    </div>
    <div>
      <button class="home-button" onclick="window.location.href='home.php'">Home</button>
      <a href="home.php"><button class="logout-button" id="logoutBtn">Logout</button></a>
    </div>
  </div> 

  <div class="container">
  
  <div class="card">
  <h2>Profile</h2>
  <p><strong>Name:</strong> <?php echo $_SESSION['username']; ?></p>
  <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
  <p><strong>Phone:</strong> <?php echo $_SESSION['phone']; ?></p>
<a href="update_student.php?id=<?php echo $_SESSION['id']; ?>">
  <button class="button">Edit Profile</button>
</a>
  
</div>



    <!-- Courses -->
    <div class="card">
      <h2>Enrolled Courses</h2>
      <ul>
        <li>Rigveda Adhyayan</li>
        <li>Sanskrut Vyakarana</li>
        <li>Darshan Shastra</li>
      </ul>
    </div>

    <!-- Attendance -->
    <div class="card">
      <h2>Attendance</h2>
      <p><strong>Present:</strong> 92%</p>
      <p><strong>Absent:</strong> 8%</p>
    </div>

    <!-- Announcements -->
    <div class="card">
      <h2>Announcements</h2>
      <ul>
        <li>📢 Veda Pathan competition on 21st April</li>
        <li>📚 New notes uploaded for Darshan Shastra</li>
      </ul>
    </div>

    <!-- Quick Links -->
    <div class="card">
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#">Download Notes</a></li>
        <li><a href="#">Exam Schedule</a></li>
        <li><a href="#">Contact Admin</a></li>
      </ul>
    </div>
  </div>


  

</body>
</html>
