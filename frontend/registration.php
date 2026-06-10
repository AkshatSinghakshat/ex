<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Registration | Adi Shankar Vaidik Vidya Sansthan</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #dbeafe, #f0fdf4);
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    .header {
      background-color: #2c3e50;
      color: white;
      width: 100%;
      padding: 30px 0;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .header h1 {
      margin: 0;
      font-size: 28px;
    }

    .registration-container {
      background-color: white;
      margin-top: 40px;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      width: 90%;
      max-width: 500px;
    }

    .registration-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 14px;
      font-size: 16px;
      background-color:rgb(225, 101, 18);
      border: none;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color:rgb(228, 85, 29);
    }

    .login-link {
      margin-top: 20px;
      text-align: center;
    }

    .login-link a {
      color:rgb(233, 132, 44);
      text-decoration: none;
      font-weight: bold;
    }

    @media (max-width: 480px) {
      .registration-container {
        padding: 30px 20px;
      }

      .header h1 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
  </div>

  <div class="registration-container">
    <h2>Student Registration</h2>
    <form action="../backend/registration_handler.php" method="POST">
      <label for="fname">Name:</label>
      <input type="text" id="name" name="name" required>
      <label for="fname">email</label>
      <input type="text" id="email" name="email" required>

      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <label for="role">Role:</label>
      <select name="role" id="role" required>
        <option value="student" selected>Student</option>
      </select>

      <button type="submit">Register</button>

      <div class="login-link">
        Already have an account? <a href="Registration_Successful.php">Login here</a>
      </div>
    </form>
  </div>

</body>
</html>
