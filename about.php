<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - About Us</title>
  <link rel="stylesheet" href="src/assets/css/styles.css">
  <link rel="stylesheet" href="src/assets/css/transitions.css">
    <link rel="stylesheet" href="src/assets/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <header>
    <div class="container header-container">
      <a href="index.php" class="logo">
        <i class="fas fa-tshirt"></i>
        <span>Fashion Store</span>
      </a>
      <div class="menu-toggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
      <nav>
          <ul>
              <li><a href="index.php">Home</a></li>
              <li><a href="seller.php">Seller Center</a></li>
              <li><a href="search.php">Search Clothing</a></li>
              <li><a href="about.php">About Us</a></li>
              <?php
              if($_SESSION["user"]==null){
                  ?>
                  <li class="auth-links" >
                      <a href="login.php" class="nav-btn">Login</a>
                      <a href="register.php" class="nav-btn">Register</a>
                  </li>
                  <?php
              }else{
                  ?>
                  <li class="auth-links" >
                      <span style="width: 120px;display: flex;align-items: center;justify-content: center;">USERNAME：<?php echo $_SESSION["user"]["username"]?></span>
                      <a href="/php/logout.php" class="nav-btn">Logout</a>
                  </li>
                  <?php
              }
              ?>
          </ul>
      </nav>
    </div>
  </header>

  <main>
    <div class="container page-transition">
      <section class="page-header slide-in-down">
        <h1>About Us</h1>
        <p>Learn about Fashion Store's story and our team.</p>
      </section>

      <section class="about-section slide-in-up">
        <div class="about-content">
          <div class="about-image">
          <img src="src/assets/images/about-img.jpg" alt="About Us" onerror="this.src='https://via.placeholder.com/500x300?text=About%20Us'">
          </div>
          <div class="about-text">
            <h2>Our Story</h2>
            <p>Fashion Store was founded in 2020 as a platform dedicated to connecting clothing sellers and buyers. Our goal is to create a simple, secure environment where people can conveniently buy and sell both secondhand and new clothing.</p>
            <p>In just a few years, we have grown to become one of the leading online clothing marketplaces, with hundreds of thousands of registered users and millions of listed items. Our platform supports various clothing transactions, including men's wear, women's wear, children's clothing, and more.</p>
            <p>We believe that every piece of clothing has its own story and value. Through our platform, these clothes can find new owners and continue their journey.</p>
          </div>
        </div>
      </section>

      <section class="mission-section slide-in-up delay-100">
        <div class="mission-container">
          <div class="mission-item">
            <div class="mission-icon">
              <i class="fas fa-bullseye"></i>
            </div>
            <div class="mission-content">
              <h3>Our Mission</h3>
              <p>To connect clothing sellers and buyers through innovative technology and excellent service, promoting sustainable clothing consumption.</p>
            </div>
          </div>
          <div class="mission-item">
            <div class="mission-icon">
              <i class="fas fa-eye"></i>
            </div>
            <div class="mission-content">
              <h3>Our Vision</h3>
              <p>To become the world's leading clothing marketplace, transforming how people buy and sell clothing.</p>
            </div>
          </div>
          <div class="mission-item">
            <div class="mission-icon">
              <i class="fas fa-heart"></i>
            </div>
            <div class="mission-content">
              <h3>Our Values</h3>
              <p>Integrity, innovation, customer focus, and sustainability are the core values we consistently uphold.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="team-section slide-in-up delay-200">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
          <div class="team-member">
            <img src="src/assets/images/team1.jpg" alt="he yinghang" onerror="this.src='https://via.placeholder.com/150x150?text=He'">
            <h3>YingHang He</h3>
            <p class="member-title">Founder & CEO</p>
            <p>He has 10 years of e-commerce experience and has held executive positions at several well-known internet companies.</p>
          </div>
          <div class="team-member">
            <img src="src/assets/images/team2.jpg" alt="Zheng Jiang" onerror="this.src='https://via.placeholder.com/150x150?text=Jiang'">
            <h3>Zheng Jiang</h3>
            <p class="member-title">Chief Operations Officer</p>
            <p>Jiang focuses on enhancing user experience and platform operational efficiency, with extensive e-commerce operations experience.</p>
          </div>
          <div class="team-member">
            <img src="src/assets/images/team3.jpg" alt="YiTong Zhang" onerror="this.src='https://via.placeholder.com/150x150?text=Zhang'">
            <h3>YiTong Zhang</h3>
            <p class="member-title">Technical Director</p>
            <p>Zhang leads our technical team, focusing on platform development and innovative technology applications.</p>
          </div>
          <div class="team-member">
            <img src="src/assets/images/team4.jpg" alt="Sarah Zhao" onerror="this.src='https://via.placeholder.com/150x150?text=Sarah'">
            <h3>Sarah Zhao</h3>
            <p class="member-title">Marketing Director</p>
            <p>Sarah is responsible for the company's marketing strategy and brand promotion, helping us continuously expand our user base.</p>
          </div>
        </div>
      </section>

      <section class="office-section slide-in-up delay-300">
        <h2>Our Office Location</h2>
        <div class="office-container">
          <div class="office-map">
          <img src="src/assets/images/map.jpg" alt="Office Map" onerror="this.src='https://via.placeholder.com/600x400?text=Map'">
          </div>
          <div class="office-info">
            <div class="office-address">
              <h3>Headquarters</h3>
              <p><i class="fas fa-map-marker-alt"></i> 123 Duane St, New York, NY 10001</p>
              <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
              <p><i class="fas fa-envelope"></i> contact@fashionstore.com</p>
            </div>
            <div class="office-hours">
              <h3>Office Hours</h3>
              <p>Monday to Friday: 9 AM - 6 PM</p>
              <p>Saturday: 10 AM - 4 PM</p>
              <p>Sunday: Closed</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section slide-in-up delay-400">
        <div class="cta-container">
          <h2>Join Our Team</h2>
          <p>We're always looking for passionate, talented individuals to join our team. If you're enthusiastic about fashion and technology, we'd love to hear from you.</p>
          <a href="#" class="btn">View Job Openings</a>
        </div>
      </section>
    </div>
  </main>

  <footer>
    <div class="container footer-container">
      <div class="footer-col">
        <h3>About Us</h3>
        <p>Fashion Store is an online clothing marketplace that connects clothing sellers and buyers. We are committed to providing a simple, secure trading experience.</p>
      </div>
      <div class="footer-col">
        <h3>Quick Links</h3>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="seller.php">Seller Center</a></li>
            <li><a href="search.php">Search Clothing</a></li>
            <li><a href="about.php">About Us</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3>Contact Us</h3>
        <ul>
          <li><i class="fas fa-map-marker-alt"></i> 123 Fashion Street, New York, NY 10001</li>
          <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
          <li><i class="fas fa-envelope"></i> contact@fashionstore.com</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        <p>&copy; 2025 Fashion Store. All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <script src="src/assets/js/main.js"></script>
</body>

</html>
