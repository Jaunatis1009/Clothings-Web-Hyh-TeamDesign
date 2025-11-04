<?php
require_once('config/config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Home</title>
  <link rel="stylesheet" href="src/assets/css/styles.css">
  <link rel="stylesheet" href="src/assets/css/transitions.css">
  <link rel="stylesheet" href="src/assets/css/carousel.css">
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
    <div class="container">
      <!-- Image Carousel -->
      <section class="carousel-container">
        <div class="carousel-slide active" style="background-image: url('https://img.freepik.com/free-psd/horizontal-banner-online-fashion-sale_23-2148585404.jpg')">
          <div class="carousel-content">
            <h2>New Collection</h2>
            <p>Discover our latest arrivals and upgrade your wardrobe with trendy pieces</p>
            <a href="search.php" class="carousel-btn">Shop Now</a>
          </div>
        </div>
        <div class="carousel-slide" style="background-image: url('https://www.sliderrevolution.com/wp-content/uploads/2023/06/fashion-shop-header-slider-for-wordpress.gif')">
          <div class="carousel-content">
            <h2>50% Off New Arrivals</h2>
            <p>Limited time offer on selected clothing items. Don't miss out!</p>
            <a href="search.php?sale=true" class="carousel-btn">See Offers</a>
          </div>
        </div>
        <div class="carousel-slide" style="background-image: url('https://www.farmers.co.nz/INTERSHOP/static/WFS/Farmers-Site/Shop-b2c-webshop/Farmers-Shop-b2c-webshop/en_NZ/LANDING-PAGES/BRAND-STYLE-CAROUSELS/dresses-by-style-carousel/FTC5176_Brand-Banner_810x600_Womens-Dresses.jpg')">
          <div class="carousel-content">
            <h2>Women's Dresses</h2>
            <p>Explore our exclusive collection of elegant dresses for every occasion</p>
            <a href="search.php?category=Dresses&gender=Women" class="carousel-btn">Browse Collection</a>
          </div>
        </div>
        <div class="carousel-slide" style="background-image: url('https://static.vecteezy.com/system/resources/thumbnails/053/875/334/small/clothing-store-interior-showcasing-a-variety-of-colorful-shirts-on-hangers-in-a-modern-retail-space-photo.jpeg')">
          <div class="carousel-content">
            <h2>Sell Your Clothes</h2>
            <p>Clean out your closet and make money by selling your pre-loved clothing</p>
            <a href="seller.php" class="carousel-btn">Become a Seller</a>
          </div>
        </div>

        <!-- Carousel Navigation -->
        <div class="carousel-nav">
          <button id="prevBtn"><i class="fas fa-chevron-left"></i></button>
          <button id="nextBtn"><i class="fas fa-chevron-right"></i></button>
        </div>

        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
          <span class="carousel-indicator active" data-slide="0"></span>
          <span class="carousel-indicator" data-slide="1"></span>
          <span class="carousel-indicator" data-slide="2"></span>
          <span class="carousel-indicator" data-slide="3"></span>
        </div>
      </section>

      <section class="hero">
        <div class="hero-content">
          <h1 class="slide-in-down">Welcome to Fashion Store</h1>
          <p class="slide-in-down delay-200">Find the perfect clothing to express your personality</p>
          <div class="slide-in-down delay-300">
            <a href="search.php" class="btn">Start Searching</a>
            <a href="seller.php" class="btn" style="margin-left: 10px;">Sell Clothing</a>
          </div>
        </div>
      </section>




      <section class="featured-categories slide-in-up">
        <h2>Popular Categories</h2>
        <div class="grid">
            <?php
            $sql = 'SELECT * FROM classify';
            $clist = fetchAll($link,$sql);
            if(is_array($clist)){
                foreach($clist as $key=>$c) {?>
                    <div class="card lift-on-hover">
                        <img src="<?php echo $c['img']?>" class="card-img" alt="Men's Clothing">
                        <div class="card-content">
                            <h3 class="card-title"><?php echo $c['name']?></h3>
                            <p class="card-text"><?php echo $c['content']?></p>
                            <a href="search.php?cid=<?php echo $c['id']?>" class="btn">View All</a>
                        </div>
                    </div>
            <?php }} ?>
        </div>
      </section>

      <section class="how-it-works slide-in-up delay-300">
        <h2>How It Works</h2>
        <div class="grid">
          <div class="card">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-search fa-3x"></i></div>
              <h3 class="card-title">1. Search Clothing</h3>
              <p class="card-text">Filter clothing by gender, category, and price range.</p>
            </div>
          </div>
          <div class="card">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-eye fa-3x"></i></div>
              <h3 class="card-title">2. View Details</h3>
              <p class="card-text">View clothing details including photos, condition, size and price.</p>
            </div>
          </div>
          <div class="card">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-comments fa-3x"></i></div>
              <h3 class="card-title">3. Contact Seller</h3>
              <p class="card-text">Once you find clothing you like, contact the seller directly.</p>
            </div>
          </div>
          <div class="card">
            <div class="card-content text-center">
              <div class="step-icon"><i class="fas fa-upload fa-3x"></i></div>
              <h3 class="card-title">4. Sell Clothing</h3>
              <p class="card-text">Become a seller and post your clothing listings on our platform.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-section slide-in-up delay-400">
        <div class="cta-container">
          <h2>Start Using Our Service</h2>
          <p>Whether you want to buy or sell clothing, our platform can meet your needs.</p>
          <div class="cta-buttons">
            <a href="register.php" class="btn">Create Account</a>
            <a href="search.php" class="btn">Browse Clothing</a>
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
</body>

</html>
