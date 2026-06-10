<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mark Attendance</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #e2e8f0, #cbd5e0);
      margin: 0;
      padding: 0;
    }

    header {
      background: linear-gradient(90deg, #4a148c, #7b1fa2);
      color: white;
      padding: 15px 20px;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
      letter-spacing: 1px;
    }

    .form-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: calc(100vh - 80px);
      padding: 20px;
    }

    .form-container {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 450px;
    }

    h2 {
      text-align: center;
      color: #2d3748;
      margin-bottom: 25px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #4a5568;
    }

    input[type="text"],
    select {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #cbd5e0;
      border-radius: 6px;
      font-size: 15px;
      background-color: #f9fafb;
    }

    input[type="submit"] {
      background-color: #3182ce;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #2b6cb0;
    }

    @media (max-width: 500px) {
      .form-container {
        padding: 30px 20px;
      }

      header h1 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Gurukul Attendance </h1>
  </header>

  <div class="form-wrapper">
    <div class="form-container">
      <h2>Mark Attendance</h2>
      <form action="../backend/mark_attendance.php" method="POST">
        <label for="student_name">Student Name:</label>
        <input type="text" id="student_name" name="student_name" required />

        <label for="status">Status:</label>
        <select id="status" name="status" required>
          <option value="Present">Present</option>
          <option value="Absent">Absent</option>
        </select>

        <input type="submit" value="Mark Attendance" />
      </form>
    </div>
  </div>

</body>
</html>
