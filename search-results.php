<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Search Results</title>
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
        <h1>Search Results</h1>
        <p id="search-params">Search Parameters: Loading...</p>
      </section>

      <section class="search-filters slide-in-up">
        <div class="filter-container">
          <button class="btn filter-btn">
            <i class="fas fa-filter"></i> Filter
          </button>
          <div class="sort-options">
            <label for="sort-by">Sort by:</label>
            <select id="sort-by" class="form-control">
              <option value="recommended">Recommended</option>
              <option value="price-low">Price: Low to High</option>
              <option value="price-high">Price: High to Low</option>
              <option value="newest">Newest First</option>
            </select>
          </div>
        </div>
      </section>

      <section class="results-section slide-in-up delay-100"><div id="search-results" class="grid">
      <?php
       /* ---------- 读取 GET 并给默认值 ---------- */
      $gender   = $_GET['gender']   ?? '';
      $cid      = $_GET['cid']      ?? '';
      $minPrice = $_GET['minPrice'] ?? '';
      $maxPrice = $_GET['maxPrice'] ?? '';

      $where = [];
      if ($gender   !== '')                 $where[] = "gender = '".mysqli_real_escape_string($link,$gender)."'";
      if ($cid      !== '' && $cid!=='all') $where[] = 'cid = '.intval($cid);
      if ($minPrice !== '' && $minPrice!=='all') $where[] = 'price >= '.floatval($minPrice);
      if ($maxPrice !== '' && $maxPrice!=='all') $where[] = 'price <= '.floatval($maxPrice);

      $whereSql = $where ? ('WHERE '.implode(' AND ', $where)) : '';
      $sql      = "SELECT * FROM goods $whereSql ORDER BY id DESC LIMIT 24";
      $list     = fetchAll($link, $sql);

        /* ---------- 输出结果 ---------- */
      if (!$list) {
        echo '<p style="text-align:center;">No items found 😢</p>';
      } else {
        foreach ($list as $g) { ?>
        <div class="card lift-on-hover">
            <img src="<?= htmlspecialchars($g['image']) ?>"
                 class="card-img"
                 alt="<?= htmlspecialchars($g['title']) ?>">
            <div class="card-content">
                <h3 class="card-title"><?= htmlspecialchars($g['title']) ?></h3>
                <p class="card-text">
                    Brand: <?= htmlspecialchars($g['brand']) ?> ,
                    Size: <?= htmlspecialchars($g['size']) ?>
                </p>
                <p class="card-price">$<?= $g['price'] ?></p>
                <a href="product-detail.php?id=<?= $g['id'] ?>"
                   class="btn">View Details</a>
            </div>
        </div>
        <?php }
        }
      ?>
      </div>

      </section>

      <section class="pagination-section slide-in-up delay-200">
        <div class="pagination">
          <a href="#" class="pagination-prev disabled">
            <i class="fas fa-chevron-left"></i> Previous
          </a>
          <div class="pagination-numbers">
            <a href="#" class="active">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <span>...</span>
            <a href="#">10</a>
          </div>
          <a href="#" class="pagination-next">
            Next <i class="fas fa-chevron-right"></i>
          </a>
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

  <!-- Additional styles to prevent jittering -->
  <style>
    .results-section {
      min-height: 400px;
    }

    #search-results {
      min-height: 400px;
    }

    .loading-indicator {
      position: relative;
      min-height: 200px;
    }

    .pagination-section {
      height: 100px;
    }
  </style>
</body>

</html>
