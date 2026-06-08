<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Nexus Academy</title>
  <link rel="stylesheet" href="style2.css">
<link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="logo">
    <div class="logo-box"></div>
    <div>
      <h1>Nexus Academy</h1>
      <span>Be a Nexusian</span>
    </div>
  </div>

  <nav>
    <a href="index.php">Home</a>
    <a href="facilities.php">Facilities</a>
    <a href="program.php">Programs</a>

  </nav>

  <button class="btn-primary" onclick="window.location.href='register.php';">
    Apply Now
</button>
</header>

<!-- TOP SECTION -->
<section class="top">
  <div class="top-text">
    <h2>Welcome to</h2>
    <h1>Nexus Academy</h1>
    <p>Your one-stop portal for all Applications</p>
  </div>

  <div class="top-card">
    <h3>Be a Nexusian.</h3>
    <blockquote>
     "Your journey starts now. At Nexus Academy, you'll learn to build beyond boundaries, 
     always connect to what's next, and innovate, create, inspire the world around you."
    </blockquote>
    <span>— Future Nexusian</span>
     <button class="btn-primary" onclick="window.location.href='register.php';">
    Apply Now
</button>
  </div>
</section>

<!-- PURPOSE SECTION -->
<section class="purpose">
  <h2>Our Purpose</h2>

  <div class="purpose-cards">
    <div class="card">
      <h3>Mission</h3>
      <p>
        To equip students with the knowledge, tools, and mentorship
        needed to transform their ideas into impactful solutions
        that address real-world challenges.
      </p>
    </div>

    <div class="card">
      <h3>Vision</h3>
      <p>
        To create a vibrant ecosystem of lifelong learners, industry
        partners, and passionate educators who are committed to
        advancing the field of computer science and its applications.
      </p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-container">

    <div class="footer-section">
      <h3>Nexus Academy</h3>
      <span class="tagline">Be a Nexusian</span>
      <p>
        Nexus Academy is a premier institution specializing in computer science
        education. We offer state-of-the-art facilities to extend its support
        and services to those who seek to advance their knowledge and skills.
      </p>
    </div>

    <div class="footer-section">
      <h4>Contact Us</h4>
      <p>
        123 Tech Boulevard, Innovation District<br>
        Metro City, 1025 Main Campus
      </p>
      <p>(02) 123 4567</p>
      <p>info@nexusacademy.edu</p>
    </div>

    <div class="footer-section">
      <h4>Office Hours</h4>
      <p>Monday to Friday:<br>8:30AM - 5:30PM</p>
      <p>Saturday:<br>9:30AM - 12:30PM</p>
    </div>

    <div class="footer-section">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#">Admissions</a></li>
        <li><a href="#">Academic Programs</a></li>
        <li><a href="#">Student Portal</a></li>
        <li><a href="#">Campus Life</a></li>
      </ul>
    </div>

  </div>

  <div class="footer-bottom">
    All Rights Reserved. Nexus Academy © 2026
  </div>
</footer>

</body>
</html>