<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Login</title>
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
        <h1>Login to Your Account</h1>
        <p>Sign in to manage your clothing listings and sales information.</p>
      </section>

      <section class="form-section slide-in-up">
        <div class="form-container">
          <div class="form-icon text-center">
            <i class="fas fa-user-circle fa-4x" style="color: var(--primary-color); margin-bottom: 1rem;"></i>
          </div>

          <form id="login-form"  action="/php/login.php" method="post">
            <div class="form-group">
              <label for="username">Username</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-user"></i></span>
                <input type="text" id="username" name="username" class="form-control" required>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group">
              <label for="password">Password</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <input type="password" id="password" name="password" class="form-control" required>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group form-check">
              <input type="checkbox" id="remember" name="remember" class="form-check-input">
              <label for="remember" class="form-check-label">Remember me</label>
           </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
          </form>

          <div class="form-footer">
            <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
            <p>Don't have an account? <a href="register.php">Register</a></p>
          </div>

          <div class="social-login">
            <p>Or login with</p>
            <div class="social-buttons">
              <button class="social-btn google">
                <i class="fab fa-google"></i> Google
              </button>
              <button class="social-btn facebook">
                <i class="fab fa-facebook-f"></i> Facebook
              </button>
            </div>
          </div>
        </div>
      </section>

      <section class="features-section slide-in-up delay-300">
        <h2>Account Features</h2>
        <div class="features-grid">
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-tshirt"></i>
            </div>
            <div class="feature-content">
              <h3>Manage Clothing</h3>
              <p>Add, edit or delete your clothing listings.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-comments"></i>
            </div>
            <div class="feature-content">
              <h3>Message Center</h3>
              <p>Communicate with buyers and answer inquiries.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-chart-bar"></i>
            </div>
            <div class="feature-content">
              <h3>Sales Analytics</h3>
              <p>View sales statistics and browse data.</p>
            </div>
          </div>
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-cog"></i>
            </div>
            <div class="feature-content">
              <h3>Account Settings</h3>
              <p>Update personal information and preferences.</p>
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

  <style>
    /* Additional login page styles */
    .input-group {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 12px;
      color: #777;
    }

    .input-group .form-control {
      padding-left: 40px;
    }

    .social-login {
      margin-top: 20px;
      text-align: center;
      border-top: 1px solid var(--border-color);
      padding-top: 20px;
    }

    .social-login p {
      margin-bottom: 15px;
      color: #777;
    }

    .social-buttons {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    .social-btn {
      flex: 1;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .social-btn i {
      margin-right: 8px;
    }

    .social-btn.google {
      background-color: #DB4437;
    }

    .social-btn.facebook {
      background-color: #4267B2;
    }

    .social-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    .feature-item {
      display: flex;
      align-items: flex-start;
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .feature-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    .feature-icon {
      font-size: 1.5rem;
      color: var(--primary-color);
      margin-right: 15px;
    }

    .feature-content h3 {
      margin-bottom: 5px;
      color: var(--dark-color);
    }

    .feature-content p {
      color: #666;
      font-size: 0.95rem;
    }
  </style>
</body>

</html>
