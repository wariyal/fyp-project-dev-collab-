<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us | DevCollab</title>
  <link rel="stylesheet" href="{{ url('/assets/style.css')}}" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <a class="logo">DevCollab</a>
    <ul class="nav-links">
      <li><a href="{{ url('/') }}">Home</a></li>
      <li><a href="{{ url('/#projects') }}">Projects</a></li>
      <li><a href="{{ url('/freelance/dashboard') }}">Freelance</a></li>
      <li><a href="{{ url('/dev_collab/about') }}" class="active">About</a></li>
      <li><a href="{{ url('/user/login') }}" class="btn">Login</a></li>
    </ul>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Meet the Team Behind <span>DevCollab</span></h1>
      <p>
        Empowering developers from Lyari to connect, collaborate, and create.
      </p>
    </div>
  </section>

  <!-- About Us Section -->
  <section class="about">
    <div class="container">
      <h2>Our Story</h2>
      <p>
        DevCollab is the brainchild of four passionate students from 
        <strong>Benazir Bhutto Shaheed University, Lyari</strong>. We saw a gap in how 
        student developers connect and work on real-world projects. Inspired by our own experiences, we set out to build a platform 
        where students can collaborate, grow their skills, and contribute to impactful tech solutions.
      </p>
      <p>
        Our journey began in Lyari — a place full of untapped talent and creative energy. As students, we often faced limitations in finding teammates, mentors, or even opportunities to show our work. 
        That’s where the idea of DevCollab came in. Why not create a space where developers can find each other, build together, and learn in the process?
      </p>
      <p>
        DevCollab is more than just a platform — it’s a movement. A mission to showcase the potential of students in Lyari and beyond. 
        It allows users to create profiles, upload projects, and connect with others who share the same passion for coding, design, and innovation.
      </p>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team">
    <div class="container">
      <h2>Meet Our Team</h2>
      <div class="team-grid">
        <div class="member-card">
          <div class="avatar"></div>
          <h3>Arisha Riaz</h3>
          <p>Frontend & UI/UX Specialist</p>
        </div>
        <div class="member-card">
          <div class="avatar"></div>
          <h3>M. Muzammil</h3>
          <p>Backend Developer</p>
        </div>
        <div class="member-card">
          <div class="avatar"></div>
          <h3>M. Wariyal</h3>
          <p>Database & System Architect</p>
        </div>
        <div class="member-card">
          <div class="avatar"></div>
          <h3>Syed Arbaz</h3>
          <p>Project Lead & Full Stack Developer</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Vision Section -->
  <section class="vision">
    <div class="container">
      <h2>Our Vision</h2>
      <p>
        We envision a future where every student developer, no matter where they come from, has the resources, connections, and confidence to work on projects that matter.
        DevCollab is our step towards building a more collaborative and inclusive tech community.
      </p>
      <p>
        Whether you're a designer, developer, or tech enthusiast, DevCollab welcomes you to be a part of this journey.
      </p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy; 2025 DevCollab. All rights reserved.</p>
    <div class="social-icons">
      <a href="#">Facebook</a> |
      <a href="#">Instagram</a> |
      <a href="#">LinkedIn</a>
    </div>
  </footer>

</body>
</html>
