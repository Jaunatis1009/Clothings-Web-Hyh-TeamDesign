<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Forgot Password</title>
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
        <h1>Forgot Password</h1>
        <p>Enter your email to reset your password.</p>
      </section>

      <section class="form-section slide-in-up">
        <div class="form-container">
          <div class="form-icon text-center">
            <i class="fas fa-key fa-4x" style="color: var(--primary-color); margin-bottom: 1rem;"></i>
          </div>

          <form id="forgot-password-form" action="/php/updatepassword.php" method="post">
            <div class="form-group">
              <label for="email">Email Address</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-envelope"></i></span>
                <input type="email" id="email" name="email" class="form-control" required>
<!--                <button type="button" id="send-code-btn" class="btn btn-secondary">Send Code</button>-->
              </div>
              <div class="error-message"></div>
            </div>

<!--            <div class="form-group">-->
<!--              <label for="verification-code">Verification Code</label>-->
<!--              <div class="input-group">-->
<!--                <span class="input-icon"><i class="fas fa-shield-alt"></i></span>-->
<!--                <input type="text" id="verification-code" name="verification-code" class="form-control" required>-->
<!--              </div>-->
<!--              <div class="error-message"></div>-->
<!--            </div>-->

            <div class="form-group">
              <label for="password">New Password</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <input type="password" id="password" name="password" class="form-control" required>
                <span class="password-toggle" onclick="togglePasswordVisibility('password')">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group">
              <label for="confirm_password">Confirm New Password</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                <span class="password-toggle" onclick="togglePasswordVisibility('confirm_password')">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
              <div class="error-message"></div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
          </form>

          <div class="form-footer">
            <p>Remember your password? <a href="login.php">Login</a></p>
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

<!--  <script src="src/assets/js/main.js"></script>-->
</body>

</html> 