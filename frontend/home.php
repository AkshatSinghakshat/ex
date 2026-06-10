<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gurukul</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      color: #333;
      background-color: #f9f9f9;
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: auto;
    }

    /* Header */
    header {
      background: linear-gradient(90deg, #4a148c, #7b1fa2);
      color: white;
      padding: 20px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    header .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    header h1 {
      font-size: 28px;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      position: relative;
      padding-bottom: 5px;
    }

    nav ul li a::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      height: 2px;
      width: 0;
      background: #ffcc80;
      transition: width 0.3s ease;
    }

    nav ul li a:hover::after {
      width: 100%;
    }

    /* Hero Section */
    .hero {
      background: url('https://source.unsplash.com/1600x600/?education,india') no-repeat center center/cover;
      height: 500px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-align: center;
    }

    .hero .container {
      background: rgba(0, 0, 0, 0.6);
      padding: 40px;
      border-radius: 10px;
    }

    .hero h2 {
      font-size: 3rem;
      margin-bottom: 15px;
    }

    .hero p {
      font-size: 1.5rem;
      margin-bottom: 25px;
    }

    .btn {
      background: #ff9800;
      color: #fff;
      padding: 12px 25px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      display: inline-block;
      transition: transform 0.3s ease, background 0.3s ease;
    }

    .btn:hover {
      background: #fb8c00;
      transform: scale(1.05);
    }

    /* About Section */
    .about {
      padding: 60px 20px;
      background: #fff;
      text-align: center;
    }

    .about h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .about p {
      max-width: 800px;
      margin: auto;
      font-size: 1.1rem;
      background: #f2f2f2;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    /* Footer */
    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      margin-top: 40px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav ul {
        flex-direction: column;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
      }

      .hero h2 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1rem;
      }

      .about p {
        font-size: 1rem;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="container">

    <h1>Adi Shankar Vaidik Vidya Sansthan</h1>
    <nav>
        <ul>
        
          <li><a href="about.php">About Us</a></li>
          <li><a href="courses.php">Courses</a></li>
          <li><a href="activity.php">Activities</a></li>
          <li><a href="login.php"> Login</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
       <div class="container">
      <h2>Welcome to Gurukul</h2>
      <p>Adi Shankar Vaidik Vidya Sansthan </p>
      <a href="about.php" class="btn">Learn More</a>
    </div>
  </section>

  <!-- About Section -->
  <section class="about">
    <h2>About Our Gurukul</h2>
    <p>
      Adi Shankar Vaidik Vidya Sansthan is a center for traditional Vedic learning blended with modern values.
      Our Gurukul system emphasizes moral, spiritual, and intellectual education to build a strong foundation for life.
    </p>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p>&copy; 2025 Gurukul. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>


