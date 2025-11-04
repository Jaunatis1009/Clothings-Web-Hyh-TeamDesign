<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Register</title>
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
        <h1>Register Center</h1>
        <p>Create an account and start useing  on our platform.</p>
      </section>

      <section class="form-section slide-in-up">
        <div class="form-container">
          <div class="form-icon text-center">
            <i class="fas fa-user-plus fa-4x" style="color: var(--primary-color); margin-bottom: 1rem;"></i>
          </div>

          <form action="/php/adduser.php" method="post">
            <div class="form-row">
              <div class="form-group">
                <label for="name">Full Name</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-user"></i></span>
                  <input type="text" id="name" name="name" class="form-control" required>
                </div>
                <div class="error-message"></div>
              </div>

              <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-envelope"></i></span>
                  <input type="email" id="email" name="email" class="form-control" required>
                </div>
                <div class="error-message"></div>
              </div>
            </div>

            <div class="form-group">
              <label for="address">Address</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-map-marker-alt"></i></span>
                <input type="text" id="address" name="address" class="form-control" required>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group">
              <label for="phone">Phone Number</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-phone"></i></span>
                <input type="tel" id="phone" name="phone" class="form-control" required>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group">
              <label for="role">Account Type</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-user-tag"></i></span>
                <select id="role" name="role" class="form-control" required>
                  <option value="">Select Account Type</option>
                  <option value="consumer">Consumer</option>
                  <option value="seller">Seller</option>
                </select>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="username">Username</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-user-tag"></i></span>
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
            </div>
         
            <div class="form-group">
              <label for="confirm_password">Confirm Password</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group form-check">
             <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
             <label for="terms" class="form-check-label">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>-->
             <div class="error-message"></div>
          </div>

            <button type="submit" class="btn btn-primary btn-block">Register</button>
          </form>

          <div class="form-footer">
            <p>Already have an account? <a href="login.php">Login</a></p>
          </div>
        </div>
      </section>

      <section class="info-section slide-in-up delay-300">
        <div class="info-container">
          <h2>Benefits of Registration</h2>
          <ul class="benefits-list">
            <li>
              <i class="fas fa-check-circle"></i>
              <div>
                <h3>Post Unlimited Products</h3>
                <p>As a registered seller, you can post unlimited clothing items.</p>
              </div>
            </li>
            <li>
              <i class="fas fa-check-circle"></i>
              <div>
                <h3>Receive Inquiry Notifications</h3>
                <p>Get instant notifications when buyers are interested in your products.</p>
              </div>
            </li>
            <li>
              <i class="fas fa-check-circle"></i>
              <div>
                <h3>Sales Analytics</h3>
                <p>Get detailed sales data and statistics to help optimize your selling strategy.</p>
              </div>
            </li>
            <li>
              <i class="fas fa-check-circle"></i>
              <div>
                <h3>Priority Listing</h3>
                <p>Registered member products get higher priority in search results.</p>
              </div>
            </li>
          </ul>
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

  <style>
    /* Additional register page styles */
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

    .benefits-list {
      list-style: none;
      padding: 0;
      margin-top: 1.5rem;
    }

    .benefits-list li {
      display: flex;
      align-items: flex-start;
      margin-bottom: 1.5rem;
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .benefits-list li:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    .benefits-list i {
      color: var(--success-color);
      font-size: 1.5rem;
      margin-right: 15px;
      margin-top: 3px;
    }

    .benefits-list h3 {
      color: var(--dark-color);
      margin-bottom: 5px;
    }

    .benefits-list p {
      color: #666;
      margin: 0;
    }

    .info-container {
      max-width: 800px;
      margin: 2rem auto;
    }

    .info-container h2 {
      text-align: center;
      margin-bottom: 1.5rem;
    }
  </style>
</body>

</html>
