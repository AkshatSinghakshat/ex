<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profile - Admin</title>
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
a{
  color:rgb(234, 236, 239);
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
    }

    .profile-box {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
    }

    .profile-detail {
      margin: 10px 0;
      font-size: 18px;
      color: #2c3e50;
    }
    
.edit-button {
    background-color: orange;
    color: white;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
.edit-button:hover {
    background-color: darkorange;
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
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <aside class="sidebar">
      <h2>Admin</h2>
      <a href="admin_dashboard.php">Dashboard</a>
     
    </aside>

    <div class="main-area">
      <div class="header">
        <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
      </div>

      <main class="main-content">
        <div class="profile-box">
          <img src="https://via.placeholder.com/120" alt="Admin Profile Photo" />
          <h2>teacher Profile</h2>
          <div class="profile-detail"><strong>Name:</strong> Ramesh Sharma</div>
          <div class="profile-detail"><strong>Email:</strong> admin@vaidyaschool.org</div>
          <div class="profile-detail"><strong>Role:</strong> Super Admin</div>
          <div class="profile-detail"><strong>Phone:</strong> +91 9876543210</div>
          <a href="update_teacher2.php?id=2" class="edit-button">Edit</a>

        </div>
        
      </main>
      
    </div>
  </div>
</body>
</html>
