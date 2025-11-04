<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Online Clothing Sales - Seller Center</title>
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
        <span>Fashion Clothing</span>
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
      <section class="seller-header slide-in-down">
        <h1>Seller Center</h1>
        <p>Manage your account and clothing listings here</p>
      </section>

      <section class="seller-options">
        <div class="grid">
          <div class="card slide-in-up">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-user-plus fa-3x"></i></div>
              <h3 class="card-title">Register as a Seller</h3>
              <p class="card-text">Create an account to start selling clothing on our platform.</p>
              <a href="register.php" class="btn">Register</a>
            </div>
          </div>
          <div class="card slide-in-up delay-100">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-sign-in-alt fa-3x"></i></div>
              <h3 class="card-title">Login to Your Account</h3>
              <p class="card-text">Already have an account? Login to manage your clothing listings.</p>
              <a href="login.php" class="btn">Login</a>
            </div>
          </div>
          <div class="card slide-in-up delay-200">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-tshirt fa-3x"></i></div>
              <h3 class="card-title">Add Clothing</h3>
              <p class="card-text">Post new clothing items to make them available to buyers.</p>
              <a href="add-clothing.php" class="btn">Add Clothing</a>
            </div>
          </div>
           <div class="card slide-in-up delay-300">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-list fa-3x"></i></div>
              <h3 class="card-title">Manage Listings</h3>
              <p class="card-text">View and manage all your published clothing listings.</p>
              <a href="my-listings.php" class="btn">My Listings</a>
            </div>
          </div>
        </div>
      </section>

      <section class="seller-info slide-in-up delay-400">
        <h2 style="margin-top: 40px;">Why Sell on Our Platform?</h2>
        <div class="benefits-grid">
          <div class="benefit-item">
            <i class="fas fa-users"></i>
            <h3>Reach a Wide Audience</h3>
            <p>Our platform has a large number of active users, ensuring your clothing is seen by more potential buyers.</p>
          </div>
          <div class="benefit-item">
            <i class="fas fa-money-bill-wave"></i>
            <h3>Zero Listing Fees</h3>
            <p>We charge no listing fees, you only pay a small commission after a successful sale.</p>
          </div>
          <div class="benefit-item">
            <i class="fas fa-shield-alt"></i>
            <h3>Secure Transactions</h3>
            <p>Our platform provides secure payment and communication channels to protect the rights of both buyers and sellers.</p>
          </div>
          <div class="benefit-item">
            <i class="fas fa-chart-line"></i>
            <h3>Sales Analytics</h3>
            <p>Get detailed sales data and analysis to help you understand customer preferences and optimize your sales strategy.</p>
          </div>
        </div>
      </section>

      <section class="seller-testimonials slide-in-up delay-500">
        <h2 style="margin-top: 40px;">Seller Testimonials</h2>
        <div class="testimonials-container">
          <div class="testimonial">
            <div class="testimonial-content">
              <p>Since selling on this platform, my sales have increased by 50%. The platform is easy to use, and buyers can easily find my products."</p>
              <div class="testimonial-author">
                <img src="src/assets/images/seller1.jpg" alt="Seller Avatar" onerror="this.src='https://via.placeholder.com/50?text=S'">
                <div>
                  <h4>ciel li</h4>
                  <p>Clothing Seller, Joined 2 years ago</p>
                </div>
              </div>
            </div>
          </div>
          <div class="testimonial">
            <div class="testimonial-content">
              <p>"The platform's transaction system is very secure, I've never had any payment issues. Customer service is also very responsive to my questions."</p>
              <div class="testimonial-author">
                <img src="src/assets/images/seller2.jpg" alt="Seller Avatar" onerror="this.src='https://via.placeholder.com/50?text=S'">
                <div>
                  <h4>Ya Nuo</h4>
                  <p>Clothing Seller, Joined 1 year ago</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <footer>
    <div class="container footer-container">
      <div class="footer-col">
        <h3>About Us</h3>
        <p>Fashion Clothing is an online clothing sales platform connecting clothing sellers and buyers. We are committed to providing users with a simple and secure trading experience.</p>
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
          <li><i class="fas fa-map-marker-alt"></i> 123 Some Street, Chaoyang District, Beijing</li>
          <li><i class="fas fa-phone"></i> +86 123 4567 8901</li>
          <li><i class="fas fa-envelope"></i> contact@fashionclothing.com</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        <p>&copy; 2025 Fashion Clothing. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="src/assets/js/main.js"></script>
</body>

</html>
