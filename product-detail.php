<?php
session_start();
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Product Details</title>
  <link rel="stylesheet" href="src/assets/css/styles.css">
  <link rel="stylesheet" href="src/assets/css/transitions.css">
    <link rel="stylesheet" href="src/assets/css/all.min.css">
    <!--  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">-->
</head>
<?php
$id  = intval($_GET['id']);          // 防止 SQL 注入
$sql = '
    SELECT g.* ,
           u.username                -- 想显示店铺名换成 s.shop_name
    FROM   goods g
    LEFT JOIN user u ON u.id = g.uid -- 若显示店铺名改连 sellers
    WHERE  g.id = ?  LIMIT 1
';

$stmt = $link->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$goods = $stmt->get_result()->fetch_assoc();
?>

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
      <section class="breadcrumbs slide-in-down">
        <a href="index.php">Home</a> &gt;
        <a href="search.php">Search Clothing</a> &gt;
        <span id="product-breadcrumb">Product Details</span>
      </section>

      <section id="product-detail" class="product-detail">
        <div class="product-images slide-in-up">
          <div class="main-image-container">
            <img id="main-product-image" src="<?php echo $goods['image']?>" alt="Product Image">
          </div>
          <div id="product-thumbnails" class="thumbnail-container">
            <!-- Thumbnails will be dynamically loaded via JavaScript -->
          </div>
        </div>

        <div class="product-info slide-in-up delay-100">
          <h1 id="product-title"><?php echo $goods['title']?></h1>
          <div class="product-price" id="product-price">$<?php echo $goods['price']?></div>
          <div class="product-description">
            <h3>Product Description</h3>
            <p id="product-description"><?= nl2br(htmlspecialchars($goods['description'])) ?></p>
          </div>
          <div class="product-meta">
            <div class="meta-item">
              <span>Brand:</span>
              <span id="product-brand"><?php echo $goods['brand']?></span>
            </div>
            <div class="meta-item">
              <span>Condition:</span>
              <span id="product-condition"><?php echo $goods['ction']?></span>
            </div>
            <div class="meta-item">
              <span>Size:</span>
              <span id="product-size"><?php echo $goods['size']?></span>
            </div>
            <div class="meta-item">
              <span>Color:</span>
              <span id="product-color"><?php echo $goods['color']?></span>
            </div>
            <div class="meta-item">
              <span>Gender:</span>
              <span id="product-gender"><?php echo $goods['gender']?></span>
            </div>

          </div>
          <div class="product-actions">
            <button class="btn btn-primary">
              <i class="fas fa-envelope"></i> Contact Seller
            </button>
           <button class="btn btn-secondary">
              <i class="fas fa-heart"></i> Save
           </button>
            <button class="btn btn-secondary">
              <i class="fas fa-share-alt"></i> Share
            </button>
          </div>
        <div class="seller-info">
        <h3>Seller Information</h3>
          <div class="seller-profile">
          <img src="src/assets/images/avatar.jpg"
              alt="Seller Avatar"
              onerror="this.src='https://via.placeholder.com/50?text=S'">

            <div>

              <h4><?= htmlspecialchars($goods['username'] ?? 'Unknown') ?></h4>

            <div class="seller-rating">
            <i class="fas fa-star"></i><i class="fas fa-star"></i>
            <i class="fas fa-star"></i><i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
            <span>(4.5)</span>
            </div>
      <p>Member for 2 years&nbsp;|&nbsp;New York</p>
    </div>
  </div>
</div>
        </div>
      </section>

      <section class="related-products slide-in-up delay-200">
        <h2>Related Clothing</h2>
        <div class="grid">
            <?php
            $sql = 'SELECT * FROM goods';
            $clist = fetchAll($link,$sql);
            if(is_array($clist)){
                foreach($clist as $key=>$c) {?>
                    <div class="card lift-on-hover">
                        <img src="<?php echo $goods['image']?>" class="card-img" alt="Similar T-shirt">
                        <div class="card-content">
                            <h3 class="card-title"><?php echo $goods['title']?></h3>
                            <p class="card-text">Brand: <?php echo $goods['brand']?>, Size: <?php echo $goods['size']?></p>
                            <p class="card-price">$<?php echo $goods['price']?></p>
                            <a href="product-detail.php?id=<?php echo $goods['id']?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php }} ?>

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
