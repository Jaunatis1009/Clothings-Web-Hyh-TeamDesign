<?php
require_once('config/config.php');
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Store - My Listings</title>
  <link rel="stylesheet" href="src/assets/css/styles.css">
  <link rel="stylesheet" href="src/assets/css/transitions.css">
    <link rel="stylesheet" href="src/assets/css/all.min.css">
    <!--  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">-->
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
        <h1>My Listings</h1>
        <p>Manage your clothing listings and track their performance</p>
      </section>
        <?php
        $uid = 0;
        if($_SESSION["user"]!=null){
            $uid = $_SESSION["user"]["id"];
        }
        $sql = 'SELECT * FROM goods where uid='.$uid;
        $list = fetchAll($link,$sql);
        ?>
      <section class="seller-dashboard slide-in-up">
        <div class="dashboard-stats">
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-tshirt"></i>
            </div>
            <div class="stat-content">
              <h3><?php echo count($list)?></h3>
              <p>Active Listings</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-eye"></i>
            </div>
            <div class="stat-content">
              <h3>127</h3>
              <p>Total Views</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-heart"></i>
            </div>
            <div class="stat-content">
              <h3>18</h3>
              <p>Favorites</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-comment"></i>
            </div>
            <div class="stat-content">
              <h3>5</h3>
              <p>Messages</p>
            </div>
          </div>
        </div>

        <div class="dashboard-actions">
          <a href="add-clothing.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Listing
          </a>
<!--          <button class="btn btn-secondary">-->
<!--            <i class="fas fa-download"></i> Export Data-->
<!--          </button>-->
        </div>
      </section>

      <section class="listings-section slide-in-up delay-100">
        <div class="listings-header">
          <h2>Your Listings</h2>
          <div class="listings-filter">
            <label for="filter-status">Filter:</label>
            <select id="filter-status" class="form-control">
              <option value="all">All</option>
              <option value="active">Active</option>
              <option value="sold">Sold</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>

        <div class="listings-table-container">
          <table class="listings-table">
            <thead>
              <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <th>Status</th>
                <th>Gender</th>
                <th>Color</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $sql = 'SELECT * FROM goods where uid='.$_SESSION["user"]["id"];
            $clist = fetchAll($link,$sql);
            if(is_array($clist)){
                foreach($clist as $key=>$c) {?>

                    <tr class="listing-item">
                        <td class="listing-image">
                            <img src="<?php echo $c['image']?>" alt="Blue T-shirt" >
                        </td>
                        <td class="listing-title"><?php echo $c['title']?></td>
                        <td class="listing-price"><?php echo $c['price']?></td>
                        <td class="listing-status"><span class="status-active">Active</span></td>
                        <td class="listing-date"><?php echo $c['gender']?></td>
                        <td class="listing-views"><?php echo $c['color']?></td>
                        <td class="listing-actions" style="height: 110px;align-items: center;">
<!--                            <button class="action-btn edit" title="Edit"><i class="fas fa-edit"></i></button>-->
                            <a href="/php/delgoods.php?id=<?php echo $c['id']?>" class="action-btn delete" title="Delete"><i class="fas fa-trash"></i></a>
<!--                            <button class="action-btn promote" title="Promote"><i class="fas fa-bullhorn"></i></button>-->
                        </td>
                    </tr>

                <?php }} ?>


            </tbody>
          </table>
        </div>

<!--        <div class="pagination">-->
<!--          <a href="#" class="pagination-prev disabled">-->
<!--            <i class="fas fa-chevron-left"></i> Previous-->
<!--          </a>-->
<!--          <div class="pagination-numbers">-->
<!--            <a href="#" class="active">1</a>-->
<!--            <a href="#">2</a>-->
<!--          </div>-->
<!--          <a href="#" class="pagination-next">-->
<!--            Next <i class="fas fa-chevron-right"></i>-->
<!--          </a>-->
<!--        </div>-->
      </section>

      <section class="performance-section slide-in-up delay-200">
        <h2>Performance Insights</h2>
        <div class="performance-charts">
          <div class="chart-container">
            <h3>Views Over Time</h3>
            <div class="chart-placeholder">
              <div class="chart-bars">
                <div class="chart-bar" style="height: 30%;" title="March 1: 15 views"></div>
                <div class="chart-bar" style="height: 50%;" title="March 5: 25 views"></div>
                <div class="chart-bar" style="height: 70%;" title="March 10: 35 views"></div>
                <div class="chart-bar" style="height: 60%;" title="March 15: 30 views"></div>
                <div class="chart-bar" style="height: 90%;" title="March 20: 45 views"></div>
              </div>
              <div class="chart-labels">
                <span>Mar 1</span>
                <span>Mar 5</span>
                <span>Mar 10</span>
                <span>Mar 15</span>
                <span>Mar 20</span>
              </div>
            </div>
          </div>
          <div class="chart-container">
            <h3>Popular Categories</h3>
            <div class="chart-placeholder">
              <div class="pie-chart">
                <div class="pie-slice slice1" title="T-shirts: 40%"></div>
                <div class="pie-slice slice2" title="Jeans: 25%"></div>
                <div class="pie-slice slice3" title="Hoodies: 20%"></div>
                <div class="pie-slice slice4" title="Others: 15%"></div>
              </div>
              <div class="pie-legend">
                <div class="legend-item"><span class="color-box color1"></span> T-shirts</div>
                <div class="legend-item"><span class="color-box color2"></span> Jeans</div>
                <div class="legend-item"><span class="color-box color3"></span> Hoodies</div>
                <div class="legend-item"><span class="color-box color4"></span> Others</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="tips-section slide-in-up delay-300">
        <h2>Tips to Increase Your Sales</h2>
        <div class="tips-carousel">
          <div class="tip-card">
            <div class="tip-icon">
              <i class="fas fa-camera"></i>
            </div>
            <div class="tip-content">
              <h3>High-Quality Photos</h3>
              <p>Listings with multiple high-quality photos get 2x more views. Take photos in good lighting from multiple angles.</p>
            </div>
          </div>
          <div class="tip-card">
            <div class="tip-icon">
              <i class="fas fa-pencil-alt"></i>
            </div>
            <div class="tip-content">
              <h3>Detailed Descriptions</h3>
              <p>Include specific measurements, materials, and condition details. Be honest about any flaws.</p>
            </div>
          </div>
          <div class="tip-card">
            <div class="tip-icon">
              <i class="fas fa-tag"></i>
            </div>
            <div class="tip-content">
              <h3>Competitive Pricing</h3>
              <p>Research similar items to set the right price. Consider occasional discounts to attract more buyers.</p>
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
    /* My Listings Page Specific Styles */
    .dashboard-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      display: flex;
      align-items: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      background-color: var(--primary-color);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
    }

    .stat-icon i {
      color: white;
      font-size: 1.5rem;
    }

    .stat-content h3 {
      font-size: 1.8rem;
      margin: 0;
      color: var(--dark-color);
    }

    .stat-content p {
      margin: 5px 0 0;
      color: #666;
    }

    .dashboard-actions {
      display: flex;
      gap: 15px;
      margin-bottom: 30px;
    }

    .listings-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .listings-filter {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .listings-filter .form-control {
      width: auto;
      min-width: 120px;
    }

    .listings-table-container {
      overflow-x: auto;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .listings-table {
      width: 100%;
      border-collapse: collapse;
    }

    .listings-table th,
    .listings-table td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
    }

    .listings-table th {
      background-color: #f9f9f9;
      font-weight: 600;
      color: var(--dark-color);
    }

    .listings-table tbody tr:hover {
      background-color: #f9f9f9;
    }

    .listing-image img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 5px;
    }

    .listing-title {
      font-weight: 500;
      color: var(--dark-color);
    }

    .listing-price {
      font-weight: 600;
      color: var(--primary-color);
    }

    .listing-status span {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .status-active {
      background-color: #e8f5e9;
      color: #2e7d32;
    }

    .status-sold {
      background-color: #e8eaf6;
      color: #3f51b5;
    }

    .status-draft {
      background-color: #fff8e1;
      color: #f57f17;
    }

    .listing-actions {
      display: flex;
      gap: 5px;
    }

    .action-btn {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: none;
      background-color: #f5f5f5;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .action-btn:hover {
      background-color: #e0e0e0;
    }

    .action-btn.edit:hover {
      background-color: #bbdefb;
      color: #1976d2;
    }

    .action-btn.delete:hover {
      background-color: #ffcdd2;
      color: #d32f2f;
    }

    .action-btn.promote:hover {
      background-color: #e1bee7;
      color: #7b1fa2;
    }

    .action-btn.publish:hover {
      background-color: #c8e6c9;
      color: #388e3c;
    }

    .performance-charts {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
      gap: 30px;
      margin-bottom: 30px;
    }

    .chart-container {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }

    .chart-container h3 {
      margin-top: 0;
      margin-bottom: 20px;
      color: var(--dark-color);
    }

    .chart-placeholder {
      height: 250px;
      display: flex;
      flex-direction: column;
    }

    .chart-bars {
      display: flex;
      justify-content: space-around;
      align-items: flex-end;
      height: 200px;
      margin-bottom: 10px;
    }

    .chart-bar {
      width: 40px;
      background-color: var(--primary-color);
      border-radius: 4px 4px 0 0;
      transition: height 0.5s ease;
    }

    .chart-labels {
      display: flex;
      justify-content: space-around;
      color: #666;
      font-size: 0.8rem;
    }

    .pie-chart {
      position: relative;
      width: 150px;
      height: 150px;
      border-radius: 50%;
      margin: 0 auto;
      background-color: #f5f5f5;
      overflow: hidden;
    }

    .pie-slice {
      position: absolute;
      width: 100%;
      height: 100%;
      clip-path: polygon(50% 50%, 100% 0, 100% 100%);
      transform-origin: center;
    }

    .slice1 {
      background-color: var(--primary-color);
      transform: rotate(0deg);
      clip-path: polygon(50% 50%, 100% 0, 100% 100%, 0 100%, 0 0);
    }

    .slice2 {
      background-color: var(--secondary-color);
      transform: rotate(144deg);
      clip-path: polygon(50% 50%, 100% 0, 100% 30%);
    }

    .slice3 {
      background-color: var(--accent-color);
      transform: rotate(216deg);
      clip-path: polygon(50% 50%, 100% 0, 60% 0);
    }

    .slice4 {
      background-color: #607d8b;
      transform: rotate(288deg);
      clip-path: polygon(50% 50%, 60% 0, 0 0);
    }

    .pie-legend {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 15px;
      margin-top: 20px;
    }

    .legend-item {
      display: flex;
      align-items: center;
      font-size: 0.9rem;
    }

    .color-box {
      width: 12px;
      height: 12px;
      margin-right: 5px;
      border-radius: 2px;
    }

    .color1 {
      background-color: var(--primary-color);
    }

    .color2 {
      background-color: var(--secondary-color);
    }

    .color3 {
      background-color: var(--accent-color);
    }

    .color4 {
      background-color: #607d8b;
    }

    .tips-carousel {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .tip-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      display: flex;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tip-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .tip-icon {
      width: 50px;
      height: 50px;
      background-color: #f5f5f5;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      flex-shrink: 0;
    }

    .tip-icon i {
      color: var(--primary-color);
      font-size: 1.5rem;
    }

    .tip-content h3 {
      margin-top: 0;
      margin-bottom: 10px;
      color: var(--dark-color);
    }

    .tip-content p {
      margin: 0;
      color: #666;
      font-size: 0.95rem;
    }

    @media (max-width: 768px) {
      .performance-charts {
        grid-template-columns: 1fr;
      }

      .listings-table th:nth-child(5),
      .listings-table td:nth-child(5),
      .listings-table th:nth-child(6),
      .listings-table td:nth-child(6) {
        display: none;
      }
    }

    @media (max-width: 576px) {
      .dashboard-actions {
        flex-direction: column;
      }

      .listings-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
    }
  </style>
</body>

</html>
