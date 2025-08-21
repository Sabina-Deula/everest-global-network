<?php
// Form Processing Logic
$status = '';
$message = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $country = htmlspecialchars(trim($_POST['country'] ?? ''));
    $message_content = htmlspecialchars(trim($_POST['message']));

    // Validate data
    if(!empty($name) && !empty($email) && !empty($phone) && !empty($message_content) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Set recipient email (change to your email)
        $to = "khagendraawasthi22@gmail.com";
        $subject = "New Inquiry from $name";
        $body = "Name: $name\nEmail: $email\nPhone: $phone\n";
        $body .= "Preferred Destination: $country\n\nMessage:\n$message_content";
        $headers = "From: $email";
        $headers .= "\r\nReply-To: $email";

        // Attempt to send email
        if(mail($to, $subject, $body, $headers)) {
            $status = 'success';
            $message = 'Thank you for your message. We will contact you soon!';
        } else {
            $status = 'error';
            $message = 'There was a problem sending your message. Please try again.';
        }
    } else {
        $status = 'error';
        $message = 'Please fill all required fields correctly.';
    }
    
    // For AJAX requests, output JSON response
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['status' => $status, 'message' => $message]);
        exit;
    }
}
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Everest Global Network - Your trusted gateway to global education. Study abroad consultancy for Canada, USA, UK, Australia with 99% visa success rate.">
    <title>Everest Global Network | Gateway to Global Education</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
 
    <style>
        /* ===== Global Styles ===== */
        :root {
            --primary-blue: #068CCE;
            --primary-red: #ed1c24;
            --dark-color: #000000;
            --light-gray: #f5f5f5;
            --white: #ffffff;
            --shadow: 0 5px 15px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            overflow-x: hidden;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        section {
            padding: 80px 0;
        }

        h1, h2, h3 {
            color: var(--primary-blue);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 3rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn {
            display: inline-block;
            padding: 15px 35px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition);
            text-align: center;
        }

        .btn-primary {
            background: var(--white);
            color: var(--primary-blue);
            box-shadow: var(--shadow);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        /* ===== Navigation ===== */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: var(--white);
            box-shadow: var(--shadow);
            z-index: 1000;
            transition: var(--transition);
        }

        nav.scrolled {
            padding: 0.5rem 0;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding:0.1px 0;
        }
        .logo img {
            height: 60px;
            transitio: var(--transition);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            padding: 0.5rem 0;  
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-blue);
            transition: var(--transition);
            transform: translateX(-50%);
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        /* ===== Hero/Banner Section (from book.html) ===== */
        .hero-banner {
            position: relative;
            width: 100%;
            height: 800px;
            background: url('home.jpg') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 80px;
            margin-top: 80px; /* Account for fixed navbar */
        }

        /* Dark overlay */
        .hero-banner::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
        }

        .hero-content {
            position: relative;
            color: white;
            max-width: 700px;
            z-index: 2;
        }

        .hero-content h1 {
            font-size: 48px;
            margin-bottom: 40px;
            line-height: 1.3;
            color: white;
        }

        .hero-btn-container {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .hero-btn {
            padding: 14px 28px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            transition: var(--transition);
        }

        .hero-start-btn {
            background-color: #068cce;
        }

        .hero-book-btn {
            background-color: #ed1c24;
        }

        .hero-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* ===== booksection== */
        .hero {
            height: 100vh;
            background: linear-gradient(135deg, var(--primary-blue) 0%, #0056b3 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            position: relative;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 2.5rem;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ===== About Section ===== */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-image img {
        margin-top: 50px;
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        /* counterup */
       .counter-box h3 {
  font-size: 32px;
  font-weight: bold;
  margin: 60px 0;
}

.counter-box p {
  font-size: 16px;
  text-transform: uppercase;
  color: #555;
  font-weight: 500;
}


        /* ===== Services Section ===== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: var(--white);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(6,140,206,0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        /* studyabroad section */
.study-countries-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 24px;
  padding: 20px;
}

.country-card {
  position: relative;
  background-size: cover;
  background-position: center;
  height: 220px;
  border-radius: 15px;
  overflow: hidden;
  transition: transform 0.3s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.country-card:hover {
  transform: scale(1.02);
}

.card-overlay {
  position: absolute;
  bottom: 20px;
  left: 20px;
  right: 20px;
  background: rgba(255,255,255,0.9);
  padding: 10px 15px;
  border-radius: 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-overlay span {
  font-weight: 600;
  font-size: 16px;
  color: #000;
}

.arrow-btn {
  text-decoration: none;
  font-size: 18px;
  font-weight: bold;
  color: #000;
  background: #e5e5e5;
  border-radius: 50%;
  padding: 6px 12px;
  transition: background 0.3s;
}

.arrow-btn:hover {
  background: #000;
  color: white;
  
}


        /* testpreparation */
            h3{
            text-align: center;
        }
        p{
            text-align: center;
        }
        		.buttons{
			display: flex;
			justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
			
		}
        .btn{
            display: inline-block;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .btn:hover{
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
        .ielts{background: #d32f2f;}
        .pte{background: #388e3c;}
        .duolingo{background: #1976d2;}
        .japanese{background: #0288d1;}
        .german{background: #fbc02d;}
        .counseling{background: rgb(137, 150, 199); 
        }
        /* ===== Contact Section ===== */
    .contact-section {
    background-color: #f9f9f9;
    padding: 80px 0;
}

.contact-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-top: 40px;
}

.contact-card {
    display: flex;
    align-items: center;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

.contact-card:hover {
    transform: translateY(-5px);
}

.icon {
    width: 50px;
    height: 50px;
    background: var(--primary-blue);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    font-size: 20px;
}

.contact-details {
    flex: 1;
}

.contact-title {
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.contact-text {
    color: #333;
    font-size: 16px;
}

.contact-text a {
    color: inherit;
    text-decoration: none;
}

.contact-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* Responsive */
@media (max-width: 768px) {
    .contact-content {
        grid-template-columns: 1fr;
    }
}

        /* ===== Footer ===== */
       * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px 0;
        }

        .footer {
            background-color: white;
            padding: 40px 20px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-content {
            display: flex;
            gap: 50px;
            margin-bottom: 30px;
        }

        .footer-left {
            flex: 2;
            max-width: 400px;
        }

        .footer-middle {
            flex: 1;
        }

        .footer-right {
            flex: 1.5;
        }

        /* Company Section */
        .company-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .logo {
            width: 200px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-bottom: 10px;
        }

        .logo img {
            width: 100%;
            height: auto;
            max-height: 80px;
            object-fit: contain;
        }

        .company-info h2 {
            display: none;
        }

        .company-tagline {
            display: none;
        }

        .company-description {
            color: #666;
            line-height: 1.6;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .comment-section {
            margin-bottom: 20px;
        }

        .comment-textarea {
            width: 100%;
            min-height: 80px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
            font-family: inherit;
            font-size: 14px;
        }

        .comment-btn {
            background-color: #1976d2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }

        .comment-btn:hover {
            background-color: #1565c0;
        }

        .social-links {
            display: flex;
            gap: 8px;
        }

        .social-link {
            width: 32px;
            height: 32px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
        }

        .facebook { background-color: #3b5998; }
        .twitter { background-color: #1da1f2; }
        .instagram { background-color: #e4405f; }
        .whatsapp { background-color: #25d366; }

        /* Links Section */
        .footer-section h3 {
            color: #1976d2;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .footer-section ul {
            list-style: none;
            margin-bottom: 25px;
        }

        .footer-section li {
            margin-bottom: 8px;
        }

        .footer-section a {
            color: #1976d2;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-section a:hover {
            text-decoration: underline;
        }

        /* Contact Section */
        .footer-section .contact-info {
            margin-bottom: 25px;
        }

        .footer-section .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 14px;
            line-height: 1.4;
        }

        .footer-section .contact-item .icon {
            color: #1976d2;
            font-size: 16px;
            margin-top: 1px;
            flex-shrink: 0;
        }

        .footer-section .contact-item .text {
            color: #333;
            flex: 1;
        }

        .footer-section .contact-item a {
            color: #1976d2;
            text-decoration: none;
        }

        .footer-section .contact-item a:hover {
            text-decoration: underline;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .hero-banner {
                padding-left: 40px;
                height: 80vh;
            }
            
            .hero-content h1 {
                font-size: 36px;
            }
        }

        /* ===== Responsive Styles ===== */
        @media (max-width: 992px) {
            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
        }
        

        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: var(--white);
                flex-direction: column;
                justify-content: flex-start;
                padding: 2rem 0;
                transition: var(--transition);
            }

            .nav-links.active {
                left: 0;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .section-title {
                font-size: 2rem;
            }
        }

        /* ===== Utility Classes ===== */
        .text-center { text-align: center; }
        .hidden { display: none; }
        .visible { display: block; }

        /* Form alerts */
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: 500;
        }
        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav id="navbar">
        <div class="container navbar">
            <div class="logo">
                <a href="#" onclick="resetPage(); return false;">
                    <video autoplay loop muted playsinline>
                        <source src="assets/logo.MP4" type="video/mp4">
                    </video>
                </a>
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="./home.html" class="nav-link active">Home</a></li>
                <li><a href="./aboutus.html" class="nav-link">About Us</a></li>
                <li><a href="./StudyAbroad.html" class="nav-link">Study Abroad</a></li>
                <li><a href="./PreparationClass.html" class="nav-link">Preparation Class</a></li>
            </ul>
            <!-- <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button> -->
        </div>
    </nav>

    <!-- Hero Banner Section (from book.html) -->
    <div class="hero-banner">
        <div class="hero-content">
            <h1>
                Study Abroad<br>
                <span style="font-size:28px; font-weight:normal;">Providing Life Changing Education Globally</span>
            </h1>

            <div class="hero-btn-container">
                <!-- Start Now → Go to study abroad page -->
                <a href="StudyAbroad.html" class="hero-btn hero-start-btn">
                    START NOW
                </a>

                <!-- Book Counseling → WhatsApp with default message -->
                <a href="https://wa.me/9779820556001?text=Hello%2C%20I%20would%20like%20to%20book%20a%20free%20online%20counseling%20session."
                   target="_blank" class="hero-btn hero-book-btn">
                    BOOK FREE ONLINE COUNSELING
                </a>
            </div>
        </div>
    </div>

    <!-- About Section -->
     <head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>University Logo Slider</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: sans-serif;
      background: #f5f5f5;
    }

    .slider-container {
      omverflow: hidden;
      background: #f5f5f5;
      padding: 20px 0;
      height: 240px;
    }

    .logo-slider {
      display: flex;
      width: max-content;
      animation: scroll 40s linear infinite;
      align-items: center;
      height: 100%;
      cursor: pointer;
    }


    .logo-box {
      background: #fff;
      padding: 15px;
      margin: 0 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 200px;
      width: 240px;
      flex-shrink: 0;
    }

    .logo-box img {
      max-height: 100%;
      max-width: 100%;
      object-fit: contain;
    }

    @keyframes scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    @media (max-width: 768px) {
      .logo-box {
        height: 140px;
        width: 180px;
        margin: 0 10px;
      }
    }
  </style>
</head>
<body>
    
   <h1 style="font-size: 24px; color: #068cce; text-align: center;">OUR UNIVERSITY PARTNERS</h1>

<div class="slider-container">
  <div class="logo-slider">
    

    <!-- UK Universities -->
    <div class="logo-box"><img src="https://awards.brandingforum.org/wp-content/uploads/2016/05/Oxford-University-Featured-Image-1024x576.jpg" alt="University of Oxford"></div>
    <div class="logo-box"><img src="https://www.cam.ac.uk/sites/default/files/secondary-logo-stacked.png" alt="University of Cambridge"></div>
    <div class="logo-box"><img src="https://bcassetcdn.com/public/blog/wp-content/uploads/2022/05/11161526/Columbia-University-Logo.png" alt="University College London"></div>

    <!-- Canada Universities -->
    <div class="logo-box"><img src="https://icon2.cleanpng.com/20180505/cdw/avsty12b8.webp" alt="University of Toronto"></div>
    <div class="logo-box"><img src="https://cdn.freebiesupply.com/logos/large/2x/mcgill-university-logo-svg-vector.svg" alt="McGill University"></div>
    <div class="logo-box"><img src="https://bcassetcdn.com/public/blog/wp-content/uploads/2022/05/11161532/Chicago-University-Logo.png" alt="University of British Columbia"></div>

    <!-- India Universities -->
    <div class="logo-box"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTb54PRQgsD35Jb12CvSVQMQrkfg1iqw0q6rw&s" alt="IIT Bombay"></div>
    <div class="logo-box"><img src="https://blog.careerguide.com/wp-content/uploads/2023/04/iit-delhi-logo.png" alt="IIT Delhi"></div>
    <div class="https://i.pinimg.com/736x/8b/c4/9d/8bc49db91a04609ff734dd620cade12a.jpg" alt="AIIMS Delhi"></div>

    <!-- USA Universities -->
    <div class="logo-box"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRtxa1ffehMUWPJRRkYA01nrGjqrnFgaBWZqg&s" alt="Harvard University"></div>
    <div class="logo-box"><img src="https://brand.mit.edu/sites/default/files/styles/tile_narrow/public/2023-08/lockup-color-BG-mit-red_0.png?itok=CGJvLQfM" alt="MIT"></div>
    <div class="logo-box"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR3jDkYBdQuEVMbQ1hy36otEDX9AlAFvvJy_g&s" alt="Stanford University"></div>

    <!-- Duplicate for Infinite Scroll -->
    <div class="logo-box"><img src="https://www.logo.wine/a/logo/University_of_Oxford/University_of_Oxford-Logo.wine.svg" alt="University of Oxford"></div>
    <div class="logo-box"><img src="https://images.seeklogo.com/logo-png/31/1/university-of-cambridge-logo-png_seeklogo-310247.png" alt="University of Cambridge"></div>
    <div class="logo-box"><img src="https://penji.co/wp-content/uploads/2019/02/University-of-Central-Florida-Education-Logo-Design-1024x536.jpg.webp" alt="University College London"></div>
    <div class="logo-box"><img src="https://upload.wikimedia.org/wikipedia/en/thumb/3/3e/University_of_Toronto_coat_of_arms.svg/512px-University_of_Toronto_coat_of_arms.svg.png" alt="University of Toronto"></div>
    <div class="logo-box"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/McGill_University_Coat_of_Arms.svg/512px-McGill_University_Coat_of_Arms.svg.png" alt="McGill University"></div>
    <div class="logo-box"><img src="https://upload.wikimedia.org/wikipedia/en/thumb/0/01/UBC_Crest_logo.svg/512px-UBC_Crest_logo.svg.png" alt="University of British Columbia"></div>
    <div class="logo-box"><img src="https://upload.wikimedia.org/wikipedia/en/thumb/4/47/IIT_Bombay_Logo.svg/512px-IIT_Bombay_Logo.svg.png" alt="IIT Bombay"></div>
    <div class="logo-box"><img src="https://upload.wikimedia.org/wikipedia/en/thumb/2/27/IIT_Delhi_Logo.svg/512px-IIT_Delhi_Logo.svg.png" alt="IIT Delhi"></div>
    <div class="logo-box"><img src="https://bcassetcdn.com/public/blog/wp-content/uploads/2022/05/11161532/Chicago-University-Logo.png" alt="AIIMS Delhi"></div>
    <div class="logo-box"><img src="https://images-platform.99static.com//t_7gMrKlGQOXGHqVwKdlhLEwsvQ=/fit-in/500x500/99designs-contests-attachments/38/38021/attachment_38021404" alt="Harvard University"></div>
    <div class="logo-box"><img src="https://penji.co/wp-content/uploads/2019/02/Princeton-University-Education-Logo-Design-1024x536.jpg.webp" alt="MIT"></div>
    <div class="logo-box"><img src="https://i.pinimg.com/736x/20/33/58/203358e5a19d1567ab83bc612ae1a61f.jpg" alt="Stanford University"></div>

  </div>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Everest Global Edge</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 40px 20px;
      text-align: center;
    }

    .title-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 40px;
    }

    h2 {
      color: #068cce;
      border-bottom: 2px solid #068cce;
      padding-bottom: 5px;
      font-size: 32px;
    }

    .grid-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .box {
      background-color: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      width: 260px;
      height: 200px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: transform 0.3s, box-shadow 0.3s;
      cursor: pointer;
      text-decoration: none;
      color: black;
    }

    .box:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    .icon {
      font-size: 40px;
      color: #068cce;
      margin-bottom: 10px;
    }

    .box h3 {
      margin: 10px 0 5px;
      font-size: 18px;
    }

    .box p {
      font-size: 14px;
      color: #444;
    }

    .footer-text {
      margin-top: 50px;
      font-size: 20px;
      color: #068cce;
      font-weight: 600;
    }
    
  </style>
</head>
<body>

  <div class="title-wrapper">
    <h2>The Everest Global Edge</h2>
  </div>

  <div class="grid-container">
    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">🌍</div>
      <h3>Global Company</h3>
      <p>With offices all over Nepal and abroad</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">✈</div>
      <h3>Exposure of our Team</h3>
      <p>Studied, Traveled Overseas</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">📜</div>
      <h3>Certifications</h3>
      <p>Including USATC, QEAC, CELTA</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">📍</div>
      <h3>Location & Infra</h3>
      <p>Strategic locations, Library, Mock Test</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">🏆</div>
      <h3>Legacy</h3>
      <p>34 years of proven track record</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">🧭</div>
      <h3>One Stop Solution</h3>
      <p>Test Prep, Study Abroad, Centers</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">✅</div>
      <h3>Visa Success Rate</h3>
      <p>Above national average</p>
    </a>

    <a href="https://everestglobalnetwork.com.np" class="box">
      <div class="icon">🌟</div>
      <h3>Visionary Leadership</h3>
      <p>Expert Advisors, Global Experience</p>
    </a>
  </div>

  

</body>
</html>


    <section id="about" class="container">
        <div class="about-content">
            <div>
                <h2 class="section-title">About Us</h2>
                <p>Everest Global Network is Nepal's leading educational consultancy, dedicated to helping students achieve their dreams of studying abroad. With our commitment to transparency and personalized approach, we guide students through every step of their international education journey.</p>
                <p>From university selection to visa processing, our experienced team ensures each student receives the attention and expertise they deserve.</p>
            </div>
            <div class="about-image">
                <img src="logo.jpg" alt="About Everest Global Network">
            </div>
        </div>
    </section>
    <!-- Google Fonts: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-color: #f0f0f0;
  }

  h2.section-heading {
    text-align: center;
    color: #003366; /* Everest Global Network color */
    font-size: 32px;
    margin: 30px 0 20px;
  }

  .carousel-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    overflow: hidden; /* masks the sliding content */
    position: relative;
  }

  .carousel-track {
    display: flex;
    align-items: stretch;
    will-change: transform;
    transition: transform 0.5s ease-in-out;
  }

  .college-slide {
    min-width: 320px;
    height: 200px;
    margin: 0 15px;           /* total horizontal gap = 30px */
    border-radius: 15px;
    background-size: cover;
    background-position: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    position: relative;
    cursor: pointer;
    transform: scale(0.95);
    transition: transform 0.3s ease;
    text-decoration: none;
    color: white;
  }

  .college-slide.active {
    transform: scale(1.05);
    z-index: 2;
  }

  .overlay {
    position: absolute;
    bottom: 0;
    background: rgba(0,0,0,0.6);
    width: 100%;
    padding: 10px;
    border-radius: 0 0 15px 15px;
  }

  .overlay h3 {
    margin: 0;
    font-size: 18px;
  }

  .overlay p {
    margin: 5px 0 0;
    font-size: 14px;
  }

  @media (max-width: 768px) {
    .college-slide {
      min-width: 250px;
      height: 160px;
    }
    .overlay h3 { font-size: 16px; }
    .overlay p { font-size: 12px; }
  }
  
</style>

<h2 class="section-heading">Colleges of India</h2>

<div class="carousel-wrapper">
  <div class="carousel-track" id="carousel">
    <!-- Slides -->
    <a href="https://www.du.ac.in" target="_blank" class="college-slide" style="background-image: url('https://images.hindustantimes.com/img/2021/09/01/550x309/b1fca652-aff2-11eb-a9a7-93aecb1414a1_1620628038748_1630495623154.jpg');">
      <div class="overlay">
        <h3>Delhi University</h3>
        <p>New Delhi</p>
      </div>
    </a>

    <a href="https://www.siu.edu.in" target="_blank" class="college-slide" style="background-image: url('https://zolostays.com/blog/wp-content/uploads/2025/05/Screenshot-2025-05-06-154408.jpg');">
      <div class="overlay">
        <h3>Symbiosis University</h3>
        <p>Pune</p>
      </div>
    </a>

    <a href="https://christuniversity.in" target="_blank" class="college-slide" style="background-image: url('https://zolostays.com/blog/wp-content/uploads/2025/05/Screenshot-2025-05-06-154408.jpg');">
      <div class="overlay">
        <h3>Christ University</h3>
        <p>Bangalore</p>
      </div>
    </a>

    <a href="https://www.amity.edu" target="_blank" class="college-slide" style="background-image: url('https://collegesgyan.com/wp-content/uploads/2024/03/Untitled-design-10-e1710144513893.webp');">
      <div class="overlay">
        <h3>Amity University</h3>
        <p>Noida</p>
      </div>
    </a>

    <a href="https://manipal.edu" target="blank" class="college-slide" style="background-image: url('https://cipher.tagoreeducons.com/uploaded_images/58874Manipal%20Uni%20Jaipur.jpg');">
      <div class="overlay">
        <h3>Manipal University</h3>
        <p>Karnataka</p>
      </div>
    </a>

    <a href="https://vit.ac.in" target="_blank" class="college-slide" style="background-image: url('https://vit.ac.in/wp-content/uploads/2023/06/banner7.webp');">
      <div class="overlay">
        <h3>VIT University</h3>
        <p>Vellore</p>
      </div>
    </a>

    <a href="https://www.iitb.ac.in" target="blank" class="college-slide" style="background-image: url('https://media.assettype.com/freepressjournal/2024-06/ccf1c257-0eb6-4958-9fd7-cdd68c9fdce4/Credit__IIT_Bombay.jpeg');">
      <div class="overlay">
        <h3>IIT Bombay</h3>
        <p>Mumbai</p>
      </div>
    </a>
  </div>
</div>

<script>
  (function () {
    const track = document.getElementById('carousel');

    function cardWidth() {
      const first = track.querySelector('.college-slide');
      if (!first) return 0;
      const rect = first.getBoundingClientRect();
      // width + horizontal gap (0 15px margins = 30px gap)
      return rect.width + 30;
    }

    function setActive() {
      // remove old active and set active on first visible card
      track.querySelectorAll('.college-slide').forEach(el => el.classList.remove('active'));
      const first = track.querySelector('.college-slide');
      if (first) first.classList.add('active');
    }

    function slideOnce() {
      const step = cardWidth();
      if (!step) return;

      // animate one card to the left
      track.style.transition = 'transform 0.5s ease-in-out';
      track.style.transform = translateX(-${step}px);

      const onEnd = () => {
        // move first card to the end
        track.appendChild(track.firstElementChild);
        // instantly reset position
        track.style.transition = 'none';
        track.style.transform = 'translateX(0)';
        // force reflow so the next transition works
        void track.offsetWidth;
        setActive();
        track.removeEventListener('transitionend', onEnd);
      };

      track.addEventListener('transitionend', onEnd, { once: true });
    }

    // initialize
    setActive();

    // auto slide every 3s
    let timer = setInterval(slideOnce, 3000);

    // pause on hover (optional but nice)
    track.addEventListener('mouseenter', () => clearInterval(timer));
    track.addEventListener('mouseleave', () => {
      timer = setInterval(slideOnce, 3000);
    });

    // keep things correct on resize
    window.addEventListener('resize', () => {
      // brief reset to avoid janky widths after resize
      track.style.transition = 'none';
      track.style.transform = 'translateX(0)';
      void track.offsetWidth;
      setActive();
    });
  })();
</script>

<!-- counterup -->
    <style>
.counter-container {
  display: flex;
  justify-content: center;
  gap: 90px; /* space between counters */
}

.counter {
  text-align: center;
}

.counter img {
  margin-top: 60px;
  width: 60px;   /* decrease this value to reduce icon size */
  height: auto;  /* keeps aspect ratio */
  margin-bottom: 10px; /* adds spacing below icon */
}
</style>

<div class="counter-container">
  <div class="counter">
    <img src="assetscounterUp/student.png" alt="">
    <div>
      <span class="count" data-target="999">0</span>
      <span>+</span>
    </div>
    <p class="text">Students</p>
  </div>

  <div class="counter">
    <img src="assetscounterUp/college.png" alt="">
    <div>
      <span class="count" data-target="300">0</span>
      <span>+</span>
    </div>
    <p class="text">Universities</p>
  </div>

  <div class="counter">
    <img src="assetscounterUp/visa.png" alt="">
    <div>
      <span class="count" data-target="99">0</span>
      <span>%</span>
    </div>
    <p class="text">Visa Rate</p>
  </div>
</div>


    <!-- Services Section -->
    <section class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <h3>Career Counseling</h3>
                <p>Personalized guidance to help students choose the right career path and study options.</p>
            </div>
            <div class="service-card">
                <h3>University Admissions</h3>
                <p>Expert support in applying to top universities worldwide with our high acceptance rates.</p>
            </div>
            <div class="service-card">
                <h3>Visa Assistance</h3>
                <p>Step-by-step guidance through the complex visa application process.</p>
            </div>
        </div>
    </section>
    <style>
  .essential-section {
    width: 100%;
    background-color: #f9f9f9;
    text-align: center;
    padding: 50px 20px;
    font-family: 'Arial', sans-serif;
  }

  .essential-section h2 {
    color: #068cce;
    font-size: 28px;
    margin-bottom: 10px;
  }

  .essential-section h3 {
    font-size: 22px;
    margin-bottom: 40px;
    color: #000;
  }

  .essential-services {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: 0 auto;
  }

  .service-box {
    background: #fff;
    width: 320px;
    height: 420px; /* Increased height */
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    color: #000;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }

  .service-box img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }

  .service-box-content {
    padding: 25px;
    flex-grow: 1;
  }

  .service-box-content h4 {
    font-size: 22px;
    margin-bottom: 10px;
  }

  .service-box-content p {
    font-size: 15px;
    color: #555;
  }

  .service-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .service-box:hover .service-box-content h4::after {
    content: " for Everest Global Network";
    display: block;
    font-size: 13px;
    color: #068cce;
    margin-top: 5px;
  }

  @media (max-width: 768px) {
    .service-box {
      width: 90%;
    }
  }
</style>

<div class="essential-section">
  <h2>Essential Services</h2>
  <h3>Get The Lowest Rate</h3>

  <div class="essential-services">
    <!-- Flight -->
    <a class="service-box" href="https://sastotickets.com/" target="_blank">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTD7Bw4J6WMPxCVpD8Mor_LFzJg0nojA8GaEQ&s" alt="Flight">
      <div class="service-box-content">
        <h4>Get Ticket</h4>
        <p>Domestic & International Tickets</p>
      </div>
    </a>

    <!-- Rooms -->
    <a class="service-box" href="https://sastotickets.com/" target="_blank">
      <img src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/555886539.webp?k=0a0e57b76947577a91608218ba5627ee68e48010cba3e298e5aeb0b3352d976a&o=" alt="Rooms">
      <div class="service-box-content">
        <h4>Get Rooms</h4>
        <p>Domestic & International Hotels</p>
      </div>
    </a>

    <!-- Forex -->
    <a class="service-box" href="https://sastotickets.com/" target="_blank">
      <img src="https://www.investopedia.com/thmb/iUd1k4-e6NpOOTOpTu_WOuGlnqc=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/5FactorsThatInfluenceExchangeRates-f305d6b13db54aa291ca07f1602d141a.jpg" alt="Forex">
      <div class="service-box-content">
        <h4>Get Forex</h4>
        <p>Purchase of Foreign Currency</p>
      </div>
    </a>
  </div>
</div>


    <!-- studyabroad -->
   <div class="study-countries-grid">
  <div class="country-card" style="background-image: url(https://www.downunderendeavours.com/wp-content/uploads/2019/05/sydney-things-to-do-800x500-Sydney-Opera-House-8.jpg);">
    <div class="card-overlay">
      <span>Study in Australia</span>
      <a href="#" class="arrow-btn">→</a>
    </div>
  </div>
  
  <div class="country-card" style="background-image: url(https://assets.insuremytrip.com/wp-content/uploads/2019/01/26102437/travel_insurance_uk_tower_bridge.webp);">
    <div class="card-overlay">
      <span>Study in United Kingdom</span>
      <a href="#" class="arrow-btn">→</a>
    </div>
  </div>

  <div class="country-card" style="background-image: url(https://travelfine.es/wp-content/uploads/2023/04/Canada-Principal.jpg);">
    <div class="card-overlay">
      <span>Study in Canada</span>
      <a href="https://everestglobalnetwork.com.np/study-in-canada-made-easy-top-10-universities-visa-tips-scholarships-2025/" class="arrow-btn">→</a>
    </div>
  </div>

  <div class="country-card" style="background-image: url(https://www.welleducationhub.edu.np/wp-content/uploads/2024/01/study-in-usa.jpg);">
    <div class="card-overlay">
      <span>Study in United States</span>
      <a href="https://everestglobalnetwork.com.np/study-in-the-usa-ultimate-guide-to-top-universities-scholarships-2025/" class="arrow-btn">→</a>
    </div>
  </div>

  <div class="country-card" style="background-image: url(https://ichef.bbci.co.uk/ace/standard/976/cpsprodpb/EECD/production/_127033116_gettyimages-457521250.jpg);">
    <div class="card-overlay">
      <span>Study in New Zealand</span>
      <a href="#" class="arrow-btn">→</a>
    </div>
  </div>

  <div class="country-card" style="background-image: url(https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTLVgOdAPcixKQHBAqqbqbXeJ5mhB3_TrfkUQ&s);">
    <div class="card-overlay">
      <span>Study in Europe</span>
      <a href="#" class="arrow-btn">→</a>
    </div>
  </div>
</div>

<!-- testprepatation -->
 <div class="container">
    <h3>Available Test Preparation Classes</h3>
    <p>We have best experienced teachers who can guide you prepare for entrance test.</p>
  <div class="buttons">
<a href="ielts.html" class="btn ielts">IELTS</a>
<a href="pte.html" class="btn pte">PTE</a>
<a href="duolingo.html" class="btn duolingo">DUOLINGO</a>
<a href="japanese.html" class="btn japanese">JAPANESE</a>
<a href="#" class="btn german">GERMAN</a>
<a href="#" class="btn counseling">COUNSELING</a>
    </div>
    </div>
  <!-- ===== Get in Touch / Contact Section ===== -->
<section id="contact" class="contact-section">
    <div class="container">
        <h2 class="section-title">Get in Touch 👋</h2>
        <p class="section-subtitle">Let's discuss your study abroad journey.</p>

        <div class="contact-content">
            <!-- Left Side: Contact Cards -->
            <div class="contact-info">
                <!-- Company Card -->
                <div class="contact-card">
                    <div class="icon">
                        <!-- <i class="fas fa-building"></i> -->
                         <img src="https://img.icons8.com/ios-filled/50/ffffff/company.png" alt="Company"/>
                    </div>
                    <div class="contact-details">
                       <a href="https://www.instagram.com/everestglobalnetwork/?__pwa=1" target="_blank" style="text-decoration: none;">
                        <div class="contact-title">Company</div>
                        <div class="contact-text">Everest Global Network</div>
                    </div>
                </div>

                <!-- Email Card -->
                <div class="contact-card">
                    <div class="icon">
                        <!-- <i class="fas fa-envelope"></i> -->
                          <img src="https://img.icons8.com/ios-filled/50/ffffff/new-post.png" alt="Email"/>
                    </div>
                    <div class="contact-details">
                        <div class="contact-title">Email</div>
                        <a href="mailto:everestglobalnetwork@gmail.com" class="contact-text">everestglobalnetwork@gmail.com</a>
                    </div>
                </div>

                <!-- WhatsApp Card -->
                <div class="contact-card">
                    <div class="icon">
                        <!-- <i class="fab fa-whatsapp"></i> -->
                              <img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png" alt="WhatsApp"/>
                    </div>
                    <div class="contact-details">
                        <div class="contact-title">WhatsApp</div>
                        <a href="https://wa.me/9779820556001" class="contact-text">+977 9820556001</a>
                    </div>
                </div>
                

                <!-- Location Card -->
                <div class="contact-card">
                    <div class="icon">
                        <!-- <i class="fas fa-map-marker-alt"></i> -->
                             <img src="https://tse3.mm.bing.net/th/id/OIP.fFv_iYn2_H0QzARaDrqJuQHaHa?r=0&pid=ImgDet&w=184&h=184&c=7&dpr=1.3&o=7&rm=3
        " alt="Location"/>
                    </div>
                    <div class="contact-details">
                        <div class="contact-title">Location</div>
                        <a href="https://maps.google.com?q=Everest+Global+Network+Tinkune+Kathmandu" target="_blank" class="contact-text">Tinkune, Kathmandu</a>
                    </div>
                </div>
            </div>
            <style>
                  .icon {
      background-color: #0066ff;
      padding: 10px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .icon img {
      width: 24px;
      height: 24px;
    }
            </style>


            <!-- Right Side: Contact Form -->
            <div class="contact-form">
                    <h3>Send us a Message</h3>
                    <form method="POST" action="" id="contactForm">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                            <div class="error-message">Please enter your full name</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                            <div class="error-message">Please enter a valid email address</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                            <div class="error-message">Please enter your phone number</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="country">Preferred Destination</label>
                            <select id="country" name="country">
                                <option value="">Select a destination</option>
                                <option value="Australia">Australia</option>
                                <option value="Canada">Canada</option>
                                <option value="USA">United States</option>
                                <option value="UK">United Kingdom</option>
                                <option value="New Zealand">New Zealand</option>
                                <option value="Europe">Europe</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" placeholder="Tell us about your study abroad goals, preferred courses, or any questions you have..." required></textarea>
                            <div class="error-message">Please enter your message</div>
                        </div>
                        
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span class="spinner">⟳</span>
                            Send Message
                        </button>
                    </form>
            </div>
        </div>
    </div>
    <style>
      /* ===== Contact Form Styles ===== */
.contact-section {
    background-color: #f9f9f9;
    padding: 80px 0;
}

.contact-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-top: 40px;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-card {
    display: flex;
    align-items: center;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
}

.contact-card:hover {
    transform: translateY(-5px);
}

.icon {
    width: 50px;
    height: 50px;
    background: var(--primary-blue);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    font-size: 20px;
}

.contact-details {
    flex: 1;
}

.contact-title {
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.contact-text {
    color: #333;
    font-size: 16px;
}

.contact-text a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s;
}

.contact-text a:hover {
    color: var(--primary-blue);
}

.contact-form {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.contact-form h3 {
    margin-bottom: 25px;
    color: var(--primary-blue);
    text-align: center;
    font-size: 24px;
}

.form-group {
    margin-bottom: 20px;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 3px rgba(6, 140, 206, 0.1);
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.error-message {
    color: #e74c3c;
    font-size: 13px;
    margin-top: 5px;
    display: none;
}

.form-group input:invalid:not(:placeholder-shown),
.form-group textarea:invalid:not(:placeholder-shown) {
    border-color: #e74c3c;
}

.form-group input:invalid:not(:placeholder-shown) + .error-message,
.form-group textarea:invalid:not(:placeholder-shown) + .error-message {
    display: block;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    background: var(--primary-blue);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.submit-btn:hover {
    background: #0574a8;
    transform: translateY(-2px);
}

.submit-btn:active {
    transform: translateY(0);
}

.spinner {
    display: none;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.submit-btn.loading .spinner {
    display: inline-block;
}

.submit-btn.loading span:not(.spinner) {
    display: none;
}

/* Form status alerts */
.form-alert {
    padding: 12px 15px;
    margin: 20px 0;
    border-radius: 8px;
    font-weight: 500;
    display: none;
}

.form-alert.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    display: block;
}

.form-alert.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    display: block;
}

/* Responsive */
@media (max-width: 768px) {
    .contact-content {
        grid-template-columns: 1fr;
    }
    
    .contact-card {
        padding: 15px;
    }
    
    .icon {
        width: 40px;
        height: 40px;
        margin-right: 15px;
        font-size: 16px;
    }
}
    </style>
</section>



    <!-- Footer -->
   <footer class="footer">
        <div class="footer-content">
            <!-- Left Section - Company Info -->
            <div class="footer-left">
                <div class="company-header">
                    <div class="logo">
                        <img src="everestlogo.jpg" alt="Everest Global Network Logo">
                    </div>
                </div>
                
                <p class="company-description">
                    Everest Global Network is your trusted guide to international education, dedicated to helping students unlock global opportunities and achieve their dreams abroad.
                </p>

                <div class="comment-section">
                    <textarea class="comment-textarea" placeholder="Leave your comment here..."></textarea>
                    <button class="comment-btn">PUBLIC COMMENT</button>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link facebook">f</a>
                    <a href="#" class="social-link twitter">t</a>
                    <a href="#" class="social-link instagram">📷</a>
                    <a href="#" class="social-link whatsapp">💬</a>
                </div>
            </div>

            <!-- Middle Section - Links -->
            <div class="footer-middle">
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#">Blogs</a></li>
                        <li><a href="#">Find Universities</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>

                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">SOP Tips</a></li>
                        <li><a href="#">Vacancies</a></li>
                        <li><a href="#">Application Resource</a></li>
                    </ul>
                </div>
            </div>

            <!-- Right Section - Contact Info -->
            <div class="footer-right">
                <div class="footer-section">
                    <h3>Head Office</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <span class="icon">📍</span>
                            <span class="text">Everest Global Network, Tinkune, Kathmandu, Nepal</span>
                        </div>
                        <div class="contact-item">
                            <span class="icon">📞</span>
                            <span class="text">+977-9820556001</span>
                        </div>
                        <div class="contact-item">
                            <span class="icon">✉</span>
                            <span class="text"><a href="mailto:everestglobalnetwork@gmail.com">everestglobalnetwork@gmail.com</a></span>
                        </div>
                    </div>

                    <h3>Branch Office</h3>
                    <div class="contact-info">
                        <div class="contact-item">
                            <span class="icon">📍</span>
                            <span class="text">Lakshya Global Network, Main Road-09, Opposite to COBASS College- Biratnagar</span>
                        </div>
                        <div class="contact-item">
                            <span class="icon">📞</span>
                            <span class="text">+977-9829757255</span>
                        </div>
                        <div class="contact-item">
                            <span class="icon">✉</span>
                            <span class="text"><a href="mailto:lakshyaglobalnetwork@gmail.com">lakshyaglobalnetwork@gmail.com</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© Copyright The Origin Tech [2025] All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // // Mobile Navigation
        // const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        // const navLinks = document.getElementById('navLinks');
        
        // mobileMenuBtn.addEventListener('click', () => {
        //     navLinks.classList.toggle('active');
        //     mobileMenuBtn.textContent = navLinks.classList.contains('active') ? '✕' : '☰';
        // });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

    
// // Form validation and submission
// document.addEventListener('DOMContentLoaded', function() {
//             const form = document.querySelector('.form-body');
            
//             form.addEventListener('submit', function(e) {
//                 e.preventDefault();
                
//                 // Basic validation
//                 let isValid = true;
//                 const requiredFields = form.querySelectorAll('[required]');
                
//                 requiredFields.forEach(field => {
//                     if (!field.value.trim()) {
//                         isValid = false;
//                         field.style.borderColor = '#e74c3c';
//                     } else {
//                         field.style.borderColor = '#ddd';
//                     }
//                 });
                
//                 // Email validation
//                 const emailField = form.querySelector('#email');
//                 if (emailField.value && !isValidEmail(emailField.value)) {
//                     isValid = false;
//                     emailField.style.borderColor = '#e74c3c';
//                 }
                
//                 if (isValid) {
//                     // Show success message
//                     alert('Thank you for your consultation request! Our education expert will contact you within 24 hours.');
//                     form.reset();
//                 } else {
//                     alert('Please fill all required fields correctly.');
//                 }
//             });
            
//             function isValidEmail(email) {
//                 const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//                 return re.test(email);
//             }
            
//             // Real-time validation
//             const formInputs = form.querySelectorAll('input, select, textarea');
//             formInputs.forEach(input => {
//                 input.addEventListener('blur', function() {
//                     if (this.hasAttribute('required') && !this.value.trim()) {
//                         this.style.borderColor = '#e74c3c';
//                     } else if (this.type === 'email' && this.value && !isValidEmail(this.value)) {
//                         this.style.borderColor = '#e74c3c';
//                     } else {
//                         this.style.borderColor = '#ddd';
//                     }
//                 });
//             });
//         });
        // Initialize Swiper for destinations
        const swiper = new Swiper('.destinations-swiper', {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 }
            }
        });

        // Counter animation
        const counters = document.querySelectorAll('.count');
        const speed = 200;

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 1);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    </script>
</body>
</html>