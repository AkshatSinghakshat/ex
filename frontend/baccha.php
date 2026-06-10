<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Information Form</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

    .form-container {
      max-width: 600px;
      margin: 50px auto;
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    h3 {
      margin-top: 30px;
      margin-bottom: 10px;
      color: #444;
      border-bottom: 1px solid #ccc;
      padding-bottom: 5px;
    }

    form label {
      display: block;
      margin-top: 18px;
      margin-bottom: 6px;
      font-weight: 600;
      color: #222;
    }

    form input[type="text"],
    form input[type="tel"],
    form input[type="file"],
    form textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }

    form input[type="text"]:focus,
    form input[type="tel"]:focus,
    form textarea:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }

    form input[type="file"] {
      padding: 8px;
      background: #f9f9f9;
      cursor: pointer;
    }

    form button {
      margin-top: 30px;
      width: 100%;
      padding: 12px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    form button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <header>
    <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
  </header>

  <div class="form-container">
    <h2>Student Information Form</h2>
<form action="../backend/submit_baccha.php" method="post" enctype="multipart/form-data">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" required />

      <label for="father">Father's Name:</label>
      <input type="text" id="father" name="father_name" required />

      <label for="mother">Mother's Name:</label>
      <input type="text" id="mother" name="mother_name" required />

      <label for="class">Class:</label>
      <input type="text" id="class" name="class" required />

      <label for="study_year_of_veda">study year of veda:</label>
      <input type="text" id="study_year_of_veda" name="study_year_of_veda" required />

      
      <label for="roll_no">roll no:</label>
      <input type="text" id="roll_no" name="roll_no" required />


      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" required pattern="[0-9]{10}" placeholder="10-digit number" />

      <label for="aadhaar_number">Aadhaar Number:</label>
      <input type="tel" id="aadhaar_number" name="aadhaar_number" required pattern="[0-9]{12}" placeholder="12-digit number" />

      <label for="photo">Upload Student Photo:</label>
      <input type="file" id="photo" name="student_image" accept="image/*" required />

      <label for="aadhaar">Upload Aadhaar Card Image:</label>
      <input type="file" id="aadhaar" name="aadhaar_image" accept="image/*" required />

      <label for="birth_certificate">Upload Birth Certificate:</label>
      <input type="file" id="birth_certificate" name="birth_certificate" accept="image/*" required />

      <label for="affidavit">Upload Affidavit:</label>
      <input type="file" id="affidavit" name="affidavit" accept="image/*" required />

      <h3>Address Details</h3>

      <label for="village">Village / Locality:</label>
      <input type="text" id="village" name="village" required />

      <label for="city">City:</label>
      <input type="text" id="city" name="city" required />

      <label for="postoffice">Post Office:</label>
      <input type="text" id="postoffice" name="post_office" required />

      <label for="district">District:</label>
      <input type="text" id="district" name="district" required />

      <label for="state">State:</label>
      <input type="text" id="state" name="state" required />

      <label for="pincode">Pincode:</label>
      <input type="text" id="pincode" name="pincode" required pattern="[0-9]{6}" placeholder="6-digit PIN" />

      <button type="submit">Submit</button>
    </form>
  </div>

  <footer>
    &copy; 2025 Gurukul | Preserving Heritage, Nurturing Minds
  </footer>

</body>
</html>
