<?php
include("../backend/profile.php");

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profile - Student</title>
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
  height: 100vh;
}

.sidebar {
  width: 200px;
  background-color: #2c3e50;
  color: white;
  padding: 20px;
  flex-shrink: 0;
  height: 100vh;
  position: fixed;
  left: 0;
  top: 0;
}

.sidebar h2 {
  margin-bottom: 30px;
  font-size: 22px;
  font-weight: 600;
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
  font-size: 16px;
}

.sidebar ul li a:hover {
  color: #1abc9c;
}

.main-area {
  margin-left: 200px;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
}

.header {
  background-color: #2c3e50;
  color: white;
  padding: 20px 30px;
  text-align: center;
}

.header h1 {
  font-size: 28px;
  white-space: nowrap;
}

.main-content {
  padding: 30px;
  overflow-y: auto;
  flex-grow: 1;
  padding-left: 220px;  /* Make space for the sidebar */
}

.profile-box {
  background-color: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  max-width: 600px;
  margin: 0 auto;
  text-align: center;
}

.profile-box img {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 20px;
  border: 3px solid #2c3e50;
}

.profile-box h2 {
  margin-bottom: 20px;
  color: #34495e;
  font-size: 22px;
  font-weight: 600;
}

.profile-detail {
  margin: 10px 0;
  font-size: 18px;
  color: #2c3e50;
}

.profile-detail strong {
  color: #1abc9c;
}

@media (max-width: 768px) {
  .sidebar {
    position: fixed;
    width: 180px;
    height: 100vh;
    z-index: 1000;
  }

  .main-area {
    margin-left: 180px;
  }

  .profile-box {
    width: 90%;
  }

  .header h1 {
    font-size: 22px;
  }

  .profile-box h2 {
    font-size: 20px;
  }

  .profile-detail {
    font-size: 16px;
  }

  .sidebar ul li a {
    font-size: 14px;
  }
}

  </style>
</head>
<body>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>Student</h2>
      <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="teacher_table.php">teacher</a></li>
        <li><a href="student_table.php">student</a></li>
        <li><a href="home.php">Logout</a></li>
      </ul>
    </aside>

    <div class="main-area">
      <div class="header">
        <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
      

      <main class="main-content">
        <div>
      <div class="profile-box">
  <img src="<?= $student['profile_photo'] ?: 'https://via.placeholder.com/120' ?>" alt="Student Profile Photo" />
  <h2>Student Profile</h2>
  <div class="profile-detail"><strong>Name:</strong> <?= $student['name'] ?></div>
  <div class="profile-detail"><strong>Email:</strong> <?= $student['email'] ?></div>
  <div class="profile-detail"><strong>Phone:</strong> <?= $student['phone'] ?></div>
  <div class="profile-detail"><strong>Phone:</strong> <?= $student['phone'] ?></div>

</div>
</div>
              </main>
    </div>
  </div>
</body>
</html>
