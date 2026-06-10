<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - Gurukul</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f4ec;
      color: #333;
    }
    .nav {
      width: 90%;
      max-width: 1100px;
      margin: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .bar {
      display: flex;
      gap: 20px;
    }
    .bar a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      font-size: 1rem;
    }
    .bar a:hover {
      text-decoration: underline;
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

    header h1 {
      margin: 0;
      font-size: 2.5rem;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      border-radius: 10px;  
      background: #f2f2f2;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    h2 {
      color: #704214;
      font-size: 2rem;
      margin-bottom: 20px;
    }

    p {
      font-size: 1.1rem;
      line-height: 1.8;
    }

    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
    }
    .buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 20px;
    }
    .button {
      background-color: bisque;
      border-radius: 15px;
      padding: 10px 20px;
      border: none;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    .button:hover {
      background: #f2f2f2;
    }
  </style>
</head>
<body>
<header>
  <div class="nav">
    <h1>Gurukul</h1>
    <nav>
      <div class="bar">
        <a href="courses.php">Courses</a>
        <a href="activity.php">Activities</a>
        <a href="login.php">Login</a>
        <a href="contact.php">Contact</a>
      </div>
    </nav>
  </div>
</header>

<div class="container">
  <h2>About Us</h2>
  <p>
    Gurukul is a traditional learning center inspired by the ancient Indian education system. Our aim is to nurture the body, mind, and spirit through a holistic approach to education, rooted in values, wisdom, and discipline.
  </p>
  <p>
    At Gurukul, students live and learn under the guidance of experienced mentors, immersing themselves in a peaceful, nature-connected environment. We focus on subjects ranging from Sanskrit, Vedas, Yoga, and Ayurveda to modern sciences, encouraging balanced growth and character development.
  </p>
  <p>
    Join us in preserving the rich heritage of our culture while embracing knowledge that transforms lives.
  </p>
  <div class="buttons">
    <button class="button">akshatsingh2210@gmail.com</button>
    <button class="button">8887600621</button>
  </div>
</div>

<footer>
  &copy; 2025 Gurukul | Preserving Heritage, Nurturing Minds
</footer>
</body>
</html>
