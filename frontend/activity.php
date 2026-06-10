<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Activities | Gurukul</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f0f8;
      color: #333;
      line-height: 1.6;
    }

    header {
      background-color: #673ab7;
      color: #fff;
      padding: 20px 0;
    }

    header .container {
      max-width: 1200px;
      margin: auto;
      padding: 0 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    header h1 {
      font-size: 28px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    nav ul li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    nav ul li a:hover {
      color: #ffeb3b;
    }

    .activities-section {
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .activities-section h2 {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 40px;
      color: #333;
      font-weight: 600;
    }

    .activity {
      background: #fff;
      padding: 25px;
      margin-bottom: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      transition: transform 0.2s ease-in-out;
    }

    .activity:hover {
      transform: translateY(-5px);
    }

    .activity h3 {
      margin-bottom: 15px;
      color: #673ab7;
      font-size: 1.5rem;
    }

    .activity p {
      margin-bottom: 10px;
    }

    .activity a {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 16px;
      background-color: #673ab7;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .activity a:hover {
      background-color: #5e35b1;
    }

    footer {
      background: #333;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }

    @media (max-width: 768px) {
      header .container {
        flex-direction: column;
        align-items: flex-start;
      }

      nav ul {
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="container">
      <h1>Gurukul</h1>
      <nav>
        <ul>
          <li><a href="student_login.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="courses.php">Courses</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="activities-section">
    <h2>Activities</h2>

    <div class="activity">
      <h3>Daily Vedic Chanting</h3>
      <p>Students participate in morning and evening Vedic recitations to enhance spiritual discipline and memorization skills.</p>
      <a href="vedic_chanting.php">Learn More</a>
    </div>

    <div class="activity">
      <h3>Yoga and Meditation</h3>
      <p>Guided yoga and meditation sessions are held daily to promote physical well-being and mental clarity.</p>
      <a href="Yoga_and_Meditation.php">Learn More</a>
    </div>

    <div class="activity">
      <h3>Sanskrit Sambhashan</h3>
      <p>Weekly Sanskrit conversation workshops help students build fluency and confidence in the language.</p>
      <a href="sanskrit_sambhashan.php">Learn More</a>
    </div>
       <div class="activity">
      <h3>Shastra Pathan (Scriptural Studies)</h3>
      <p>Regular study sessions focused on scriptures like the Vedas, Upanishads, Bhagavad Gita, and other classical texts.</p>
      <a href="shastra_pathan.php">Learn More</a>
    </div>

    <div class="activity">
      <h3>Rudrabhishek</h3>
      <p>Rudrabhishek is a Hindu ritual where Lord Shiva is worshipped through the recitation of the Rudra Sukta, a Vedic hymn. This puja is believed to bring spiritual growth, remove negative energies, and promote overall well-being.</p>
      <a href="rudrabhishek.php">Learn More</a>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Gurukul. All rights reserved.</p>
  </footer>
</body>
</html>
