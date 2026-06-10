<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Gurukul Courses</title>
  <style>
    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #fff8e7;
    }
    
    .nav {
      width: 90%;
      max-width: 1100px;
      margin: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color:rgb(229, 220, 220);
    }
    .heading{
      background-color:rgb(249, 244, 242);   
         text-align: center;

    }
    header {
      background: linear-gradient(90deg, #4a148c, #7b1fa2);
      color:rgb(229, 220, 220);
      padding: 20px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 6px rgba(237, 228, 228, 0.1);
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
    h1 {
      margin: 0;
      font-size: 2.5rem;
    }

    .courses-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 40px;
    }

    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
      position: sticky;
      bottom: 0;

    }
    .course-card {
      background-color: #fdf6e3;
      border: 1px solid rgb(246, 241, 235);
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      text-align: center;
      transition: transform 0.2s ease-in-out;
    }

    .course-card:hover {
      transform: translateY(-5px);
    }

    .course-title {
      font-size: 1.5rem;
      color: #6d4c41;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .course-description {
      font-size: 1rem;
      color: #4e342e;
    }
  </style>
</head>
<body>
<header>
  <div class="nav">
    <h1>Gurukul</h1>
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

<div class="heading">
<h2>🕉️ Gurukul Courses</h2>
    <h3>Explore the ancient wisdom through modern learning</h3>
 </div>
  <section class="courses-container">
    <div class="course-card">
      <div class="course-title">Vedic Studies</div>
      <div class="course-description">Learn the four Vedas, chanting techniques, and ancient philosophies.</div>
    </div>
    <div class="course-card">
      <div class="course-title">Sanskrit</div>
      <div class="course-description">Master Sanskrit grammar, conversation, and literature reading.</div>
    </div>
    <div class="course-card">
      <div class="course-title">Yoga & Meditation</div>
      <div class="course-description">Daily practice of asanas, pranayama, and mindfulness techniques.</div>
    </div>
    <div class="course-card">
      <div class="course-title">Ayurveda</div>
      <div class="course-description">Discover the science of life, herbal medicine, and holistic healing.</div>
    </div>
    <div class="course-card">
      <div class="course-title">Bhagavad Gita</div>
      <div class="course-description">Verse-by-verse study with traditional commentary and life applications.</div>
    </div>
  </section>
  <footer>
  &copy; 2025 Gurukul | Preserving Heritage, Nurturing Minds
</footer>
</body>
</html>
