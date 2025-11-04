<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - Add Clothing</title>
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
        <h1>Add Clothing</h1>
        <p>Fill in the information below to post your clothing listing.</p>
      </section>

      <section class="form-section slide-in-up">
        <div class="form-container">
          <form id="add-clothing-form"  action="/php/addgoods.php" method="post"  enctype="multipart/form-data">
            <div class="form-group">
              <label for="title">Title</label>
              <div class="input-group">
                <span class="input-icon"><i class="fas fa-tag"></i></span>
                <input type="text" id="title" name="title" class="form-control" required>
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="gender">Gender</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-venus-mars"></i></span>
                  <select id="gender" name="gender" class="form-control" required>
                    <option value="">-- Select --</option>
                    <option value="Women">Women</option>
                    <option value="Men">Men</option>
                  </select>
                </div>
                <div class="error-message"></div>
              </div>

              <div class="form-group">
                <label for="category">Category</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-tshirt"></i></span>
                  <select id="cid" name="cid" class="form-control" required>
                      <?php
                      $sql = 'SELECT * FROM classify';
                      $clist = fetchAll($link,$sql);
                      if(is_array($clist)){
                          foreach($clist as $key=>$c) {?>
                              <option value="<?php echo $c['id']?>"><?php echo $c['name']?></option>
                          <?php }} ?>
                  </select>
                </div>
                <div class="error-message"></div>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="condition">Condition</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-star"></i></span>
                  <select id="condition" name="condition" class="form-control" required>
                    <option value="">-- Select --</option>
                    <option value="New">New</option>
                    <option value="Used">Used</option>
                  </select>
                </div>
                <div class="error-message"></div>
              </div>

              <div class="form-group">
                <label for="color">Color</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-palette"></i></span>
                  <input type="text" id="color" name="color" class="form-control" required>
                </div>
                <div class="error-message"></div>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="size">Size</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-ruler"></i></span>
                  <input type="text" id="size" name="size" class="form-control" required>
                </div>
                <div class="error-message"></div>
              </div>

              <div class="form-group">
                <label for="brand">Brand</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-copyright"></i></span>
                  <input type="text" id="brand" name="brand" class="form-control" required>
                </div>
                <div class="error-message"></div>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="location">Location</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-map-marker-alt"></i></span>
                  <input type="text" id="location" name="location" class="form-control" required>
                </div>
                <div class="error-message"></div>
              </div>

              <div class="form-group">
                <label for="price">Price ($)</label>
                <div class="input-group">
                  <span class="input-icon"><i class="fas fa-dollar-sign"></i></span>
                  <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" required>
                </div>
                <div class="error-message"></div>
              </div>
            </div>

            <div class="form-group">
              <label for="description">Description</label>
              <textarea id="description" name="description" class="form-control" rows="5" required></textarea>
              <div class="error-message"></div>
            </div>

            <div class="form-group">
              <label for="image">Clothing Image</label>
              <div class="image-upload-container">
                <input type="file" id="img" name="img" multiple class="form-control-file" accept="image/*" required onchange="previewImage(event)">
                <img id="image-preview" src="#" alt="Image Preview" style="display: none; max-width: 100%; margin-top: 10px;">
              </div>
              <div class="error-message"></div>
            </div>

            <div class="form-group form-check">
              <input type="checkbox" id="terms" name="terms" class="form-check-input" required
            <label for="terms" class="form-check-label">I confirm all information is true and I agree to the <a href="#">Terms of Service</a></label>
            <div class="error-message"></div>
         </div>

            <button type="submit" class="btn btn-primary btn-block">Publish Listing</button>
          </form>
        </div>
      </section>

      <section class="tips-section slide-in-up delay-300">
        <div class="tips-container">
          <h2>Listing Tips</h2>
          <ul class="tips-list">
            <li>
              <i class="fas fa-lightbulb"></i>
              <div>
                <h3>Add Clear Photos</h3>
                <p>Using bright, clear photos will make your clothing more attractive to buyers.</p>
              </div>
            </li>
            <li>
              <i class="fas fa-lightbulb"></i>
              <div>
                <h3>Detailed Description</h3>
                <p>Provide detailed information about the clothing, including material, style, and suitable occasions.</p>
              </div>
            </li>
            <li>
              <i class="fas fa-lightbulb"></i>
              <div>
                <h3>Fair Pricing</h3>
                <p>Set a reasonable price based on the condition of the clothing and current market trends.</p>
              </div>
            </li>
            <li>
              <i class="fas fa-lightbulb"></i>
              <div>
                <h3>Stay Connected</h3>
                <p>Respond promptly to buyer inquiries to increase your chances of selling.</p>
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

<script src="src/assets/js/main.js"></script>
</body>

</html>
