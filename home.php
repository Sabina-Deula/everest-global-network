<?php
// home.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Everest Global Network</title>

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Custom Styles -->
  <link rel="stylesheet" href="Scriptt.css">
  <link rel="stylesheet" href="style.css">

  <style>
    /* Reset & Base */
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #fff;
      color: #333;
    }

    h1, h2, h3, p {
      margin: 0;
    }

    a {
      text-decoration: none;
      color: inherit;
      transition: 0.3s;
    }

    /* Navbar */
    nav {
      background: #0066ff;
      padding: 15px;
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      max-width: 1200px;
      margin: auto;
    }

    .navbar .logo video {
      height: 50px;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    .nav-links li {
      position: relative;
    }

    .nav-links a {
      color: #fff;
      font-weight: 500;
    }

    .nav-links a:hover {
      color: #ffcc00;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      top: 35px;
      left: 0;
      z-index: 99;
      border-radius: 6px;
      overflow: hidden;
    }

    .dropdown-content a {
      display: block;
      padding: 8px 15px;
      color: #333;
      font-size: 14px;
    }

    .nav-links li:hover .dropdown-content {
      display: block;
    }

    /* Hero */
    #home {
      text-align: center;
      padding: 80px 20px;
      background: #f0f6ff;
    }

    #home h1 {
      font-size: 40px;
      margin-bottom: 10px;
    }

    #home p {
      font-size: 18px;
      margin-bottom: 25px;
    }

    .btn {
      display: inline-block;
      padding: 12px 25px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 25px;
      border: none;
      cursor: pointer;
      background: #0066ff;
      color: #fff;
      transition: 0.3s;
    }

    .btn:hover {
      background: #000;
      color: #fff;
    }

    /* Counter */
    .counter-container {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin: 60px auto;
      max-width: 1000px;
      flex-wrap: wrap;
    }

    .counter {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      width: 250px;
    }

    .counter img {
      width: 60px;
      margin-bottom: 10px;
    }

    .count {
      font-size: 32px;
      font-weight: bold;
      color: #0066ff;
    }

    .text {
      font-size: 16px;
      margin-top: 5px;
    }

    /* Study Destinations */
    h2 {
      text-align: center;
      margin: 60px 0 20px;
      font-size: 28px;
    }

    .swiper-slide {
      display: flex;
      justify-content: center;
    }

    .card {
      position: relative;
      width: 90%;
      max-width: 350px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      transition: transform 0.3s;
      background: #fff;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .card-content {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
    }

    /* Contact */
    .contact-section {
      max-width: 500px;
      margin: 80px auto;
      text-align: center;
    }

    .contact-section h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .contact-section p {
      font-size: 16px;
      margin-bottom: 25px;
    }

    .contact-card {
      background: #fff;
      border-radius: 12px;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-bottom: 15px;
      transition: transform 0.2s;
    }

    .contact-card:hover {
      transform: scale(1.02);
    }

    .icon {
      background: #0066ff;
      padding: 10px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .icon img {
      width: 24px;
      height: 24px;
      filter: brightness(0) invert(1);
    }

    .contact-info {
      text-align: left;
    }

    .contact-title {
      font-weight: 600;
      font-size: 16px;
    }

    .contact-detail {
      font-size: 14px;
      color: #444;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="navbar">
      <div class="logo">
        <a href="index.php">
          <video autoplay loop muted playsinline>
            <source src="assets/logo.mp4" type="video/mp4">
          </video>
        </a>
      </div>
      <ul class="nav-links">
        <li><a href="#home" class="active">Home</a></li>
        <li><a href="#aboutus">About Us</a></li>
        <li>
          <a href="#StudyAbroad">Study Abroad</a>
          <div class="dropdown-content">
            <a href="#canada">Canada</a>
            <a href="#usa">USA</a>
            <a href="#uk">UK</a>
            <a href="#australia">Australia</a>
            <a href="#japan">Japan</a>
            <a href="#india">India</a>
          </div>
        </li>
        <li>
          <a href="#preparationClass">Preparation Test</a>
          <div class="dropdown-content">
            <a href="#ielts">IELTS</a>
            <a href="#pte">PTE</a>
            <a href="#gmat">GMAT</a>
          </div>
        </li>
        <li><a href="#blogs">Blogs</a></li>
        <li><a href="#contact">Contact Us</a></li>
        <li><a href="#loginSignup">Login/Signup</a></li>
      </ul>
    </div>
  </nav>

  <!-- Hero -->
  <section id="home">
    <h1>Everest Global Network</h1>
    <p>Providing Life Changing Education Globally</p>
      <div class="buttons">
<a href="application.html" class="btn apply">APPLY</a></div>
  </section>

  <!-- Counters -->
  <div class="counter-container">
    <div class="counter">
      <img src="assetscounterUp/student.png" alt="Students">
      <div><span class="count" data-target="999">0</span>+</div>
      <p class="text">Students</p>
    </div>
    <div class="counter">
      <img src="assetscounterUp/college.png" alt="Universities">
      <div><span class="count" data-target="300">0</span>+</div>
      <p class="text">Universities</p>
    </div>
    <div class="counter">
      <img src="assetscounterUp/visa.png" alt="Visa Rate">
      <div><span class="count" data-target="99">0</span>%</div>
      <p class="text">Visa Rate</p>
    </div>
  </div>

  <!-- Study Destinations -->
  <h2 id="StudyAbroad">Our Study Destinations</h2>
  <div class="swiper study-destinations">
    <div class="swiper-wrapper">
      <div class="swiper-slide card">
        <img src="australia.jpg" alt="Study in Australia">
        <div class="card-content"><a href="australia.php" class="btn">Study in Australia ➝</a></div>
      </div>
      <div class="swiper-slide card">
        <img src="uk.jpg" alt="Study in UK">
        <div class="card-content"><a href="uk.php" class="btn">Study in UK ➝</a></div>
      </div>
      <div class="swiper-slide card">
        <img src="canada.jpg" alt="Study in Canada">
        <div class="card-content"><a href="canada.php" class="btn">Study in Canada ➝</a></div>
      </div>
      <div class="swiper-slide card">
        <img src="usa.jpg" alt="Study in USA">
        <div class="card-content"><a href="usa.php" class="btn">Study in USA ➝</a></div>
      </div>
      <div class="swiper-slide card">
        <img src="newzealand.jpg" alt="Study in New Zealand">
        <div class="card-content"><a href="newzealand.php" class="btn">Study in New Zealand ➝</a></div>
      </div>
      <div class="swiper-slide card">
        <img src="europe.jpg" alt="Study in Europe">
        <div class="card-content"><a href="europe.php" class="btn">Study in Europe ➝</a></div>
      </div>
    </div>
    <!-- Swiper Controls -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
  </div>

  <!-- Contact -->
  <div class="contact-section" id="contact">
    <h2>Get in Touch 👋</h2>
    <p>Let’s discuss your project.</p>

    <div class="contact-card">
      <div class="icon"><img src="https://img.icons8.com/ios-filled/50/ffffff/company.png" alt="Company"/></div>
      <div class="contact-info">
        <a href="https://www.instagram.com/everestglobalnetwork/?__pwa=1" target="_blank">
          <div class="contact-title">Company</div>
          <div class="contact-detail">Everest Global Network</div>
        </a>
      </div>
    </div>

    <div class="contact-card">
      <div class="icon"><img src="https://img.icons8.com/ios-filled/50/ffffff/new-post.png" alt="Email"/></div>
      <div class="contact-info">
        <a href="mailto:everestglobalnetwork@gmail.com" target="_blank">
          <div class="contact-title">Email</div>
          <div class="contact-detail">everestglobalnetwork@gmail.com</div>
        </a>
      </div>
    </div>

    <div class="contact-card">
      <div class="icon"><img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png" alt="WhatsApp"/></div>
      <div class="contact-info">
        <a href="https://wa.me/9779820556001" target="_blank">
          <div class="contact-title">WhatsApp</div>
          <div class="contact-detail">+977 9820556001</div>
        </a>
      </div>
    </div>

    <div class="contact-card">
      <div class="icon"><img src="https://img.icons8.com/ios-filled/50/ffffff/marker.png" alt="Location"/></div>
      <div class="contact-info">
        <a href="https://www.google.com/maps/place/Everest+Global+Network,+Tinkune,+Kathmandu,+Nepal" target="_blank">
          <div class="contact-title">Location</div>
          <div class="contact-detail">Tinkune, Kathmandu</div>
        </a>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    // Swiper Init
    new Swiper(".study-destinations", {
      slidesPerView: 1,
      spaceBetween: 20,
      loop: true,
      pagination: { el: ".swiper-pagination", clickable: true },
      navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
      breakpoints: {
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 }
      }
    });

    // Counter Animation
    const counters = document.querySelectorAll('.count');
    const speed = 200;

    counters.forEach(counter => {
      const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const inc = target / speed;

        if (count < target) {
          counter.innerText = Math.ceil(count + inc);
          setTimeout(updateCount, 20);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    });
  </script>
</body>
</html>
