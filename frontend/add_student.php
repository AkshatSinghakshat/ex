<?php 

?><!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
  <style>
    body{
      margin: 0;
      padding: 0;
    }
    header {
            background: linear-gradient(90deg, #4a148c, #7b1fa2);
            color: white;
            padding: 20px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
              
    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
    }

    form {
      max-width: 400px;
      margin: auto;
      padding: 45px;
      background: #f2f2f2;
      border-radius: 10px;
    }

    input[type="text"], input[type="number"], input[type="email"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    input[type="submit"] {
      background-color:rgb(241, 76, 17);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color:rgb(242, 121, 22);
    }
  </style>
</head>
<header>
    <div class="nav">
        <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
    </div>
</header>
<body>

  <h2 style="text-align:center;">Add Student</h2>

  <form action="../backend/insert_student.php" method="POST">
    
    <label>Full Name:</label>
    <input type="text" name="name" required>
    <label>Email:</label>
    <input type="email" name="email" required>
    <label>Phone:</label>
    <input type="text" name="phone" required>
    <input type="submit" value="Insert Record">
  </form>
  <footer>
  &copy; 2025 Gurukul | Preserving Heritage, Nurturing Minds
</footer>
</body>
</html>
