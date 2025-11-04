<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Search Clothing</title>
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
        <h1>Search Clothing</h1>
        <p>Filter clothing according to your preferences and find the perfect match.</p>
      </section>

      <section class="search-section slide-in-up">
        <form class="search-form" action="/search.php">
          <div class="form-group">
            <label for="search-gender">Gender</label>
            <select id="search-gender" name="gender" class="form-control" required>
              <option value="">-- Select Gender --</option>
              <option value="Women">Women</option>
              <option value="Men">Men</option>
            </select>
          </div>
          <div class="form-group">
            <label for="search-category">Category</label>
            <select id="search-category" name="cid" class="form-control" required>
              <option value="">-- Select Category --</option>
                <option value="all">ALL</option>
                <?php
                $sql = 'SELECT * FROM classify';
                $clist = fetchAll($link,$sql);
                if(is_array($clist)){
                    foreach($clist as $key=>$c) {?>
                        <option value="<?php echo $c['id']?>"><?php echo $c['name']?></option>
                    <?php }} ?>
            </select>
          </div>

          <div class="form-group">
            <label for="search-min-price">Minimum Price ($)</label>
            <input type="number" id="search-min-price" name="minPrice" class="form-control" min="0" value="0" required>
          </div>

          <div class="form-group">
            <label for="search-max-price">Maximum Price ($)</label>
            <input type="number" id="search-max-price" name="maxPrice" class="form-control" min="0" value="1000" required>
          </div>

          <div class="form-group" style="flex-basis: 100%; margin-top: 10px;">
            <button type="submit" class="btn btn-primary">Search</button>
          </div>
        </form>
      </section>

      <section class="filter-section slide-in-up delay-100">
        <div class="filter-container">
         <h2>Popular Filters</h2>
          <div class="filter-tags">
            <a href="search-results.php?gender=Women&category=All&minPrice=0&maxPrice=1000" class="filter-tag">Women's Clothing</a>
           <a href="search-results.php?gender=Men&category=All&minPrice=0&maxPrice=1000" class="filter-tag">Men's Clothing</a>
           <a href="search-results.php?gender=All&category=T-shirts&minPrice=0&maxPrice=1000" class="filter-tag">T-shirts</a>
            <a href="search-results.php?gender=All&category=Hoodies&minPrice=0&maxPrice=1000" class="filter-tag">Hoodies</a>
            <a href="search-results.php?gender=All&category=Jeans&minPrice=0&maxPrice=1000" class="filter-tag">Jeans</a>
           <a href="search-results.php?gender=All&category=Dresses&minPrice=0&maxPrice=1000" class="filter-tag">Dresses</a>
           <a href="search-results.php?gender=All&category=All&minPrice=0&maxPrice=100" class="filter-tag">Under $100</a>
            <a href="search-results.php?gender=All&category=All&minPrice=100&maxPrice=300" class="filter-tag">$100-300</a>
            <a href="search-results.php?gender=All&category=All&minPrice=300&maxPrice=1000" class="filter-tag">$300+</a>
           <a href="search-results.php?gender=All&category=All&condition=New&minPrice=0&maxPrice=1000" class="filter-tag">New Items</a>
         </div>
        </div>
    </section>

      <section class="featured-section slide-in-up delay-200">
        <h2>Featured Clothing</h2>
        <div class="grid">

            <?php
            $where = " where 1=1 ";
            $gender   = $_GET['gender']   ?? '';   // 没传时默认为空串
            $cid      = $_GET['cid']      ?? '';
            $maxPrice = $_GET['maxPrice'] ?? '';   // 也可设 0
            $minPrice = $_GET['minPrice'] ?? '';
            if ($gender !== '') {
            $where .= " AND gender='".mysqli_real_escape_string($link, $gender)."'";
            }
            if ($cid !== '' && $cid !== 'all') {
            $where .= " AND cid=".intval($cid);
            }
            if ($maxPrice !== '' && $maxPrice !== 'all') {
            $where .= " AND price<=".floatval($maxPrice);
            }
            if ($minPrice !== '' && $minPrice !== 'all') {
            $where .= " AND price>=".floatval($minPrice);
            }
            $sql = '';
            if ($_GET==null){
                $sql = 'SELECT * FROM goods';
            }else{
                $sql = 'SELECT * FROM goods'.$where;
            }
            $clist = fetchAll($link,$sql);
            if(is_array($clist)){
                foreach($clist as $key=>$c) {
                  ?>
                    <div class="card lift-on-hover">
                        <img src="<?php echo $c['image']?>" class="card-img" alt="Blue T-shirt">
                        <div class="card-content">
                            <h3 class="card-title"><?php echo $c['title']?></h3>
                            <p class="card-text">Brand: <?php echo $c['brand']?>, Size: <?php echo $c['size']?></p>
                            <p class="card-price">$<?php echo $c['price']?></p>
                            <a href="product-detail.php?id=<?php echo $c['id']?>" class="btn">View Details</a>
                        </div>
                    </div>

            <?php }
          } else {                          
            echo '<p class="no-results">No items found 😢</p>';
            }?>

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
