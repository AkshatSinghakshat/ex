<?php
include("../backend/student_record2.php");
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Send Message</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      
      margin: 0;
    }

    header {
      background: linear-gradient(90deg, #4a148c, #7b1fa2);
      color: white;
      padding: 20px 0;
      text-align: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    h2 {
      color: #333;
      text-align: center;
      margin-top: 30px;
    }

    form {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      max-width: 400px;
      margin: 30px auto;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }

    input[type="text"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
    }

    input[type="submit"]:hover {
      background-color: #45a049;
    }

    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
  </header>

  <h2>Send Message to Student</h2>
<form action="../backend/insert_message.php" method="POST">
  <input type="hidden" name="student_id" value="<?php echo $_GET['id']; ?>">
  <label for="message">Message:</label>
  <textarea name="message" rows="5" required></textarea>

  <input type="submit" value="Send Message">
  
</form>


  <footer>
    &copy; 2025 Gurukul | Preserving Heritage, Nurturing Minds
  </footer>

</body>
</html>
