<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Deals - ResQmart</title>
  <style>
    /* CSS Variables for Consistent Theming */
    :root {
      --primary-color: #4caf50;
      --text-color: #2f4f2f;
      --white: #ffffff;
      --shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      --border-radius: 10px;
      --transition: all 0.3s ease;
    }

    /* Global Styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--text-color);
      line-height: 1.6;
    }

    /* Header Styles */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background-color: var(--white);
      box-shadow: var(--shadow);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .header .logo {
      display: flex;
      align-items: center;
      font-size: 1.5em;
      font-weight: bold;
    }

    .header .logo img {
      width: 28px;
      height: 28px;
      margin-right: 10px;
      transition: var(--transition);
    }

    .header .logo:hover img {
      transform: rotate(20deg);
    }

    .header nav {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .header nav a {
      text-decoration: none;
      color: var(--text-color);
      font-weight: 500;
      position: relative;
      transition: var(--transition);
    }

    .header nav a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      background-color: var(--primary-color);
      bottom: -5px;
      left: 0;
      transition: var(--transition);
    }

    .header nav a:hover::after {
      width: 100%;
    }

    .header nav a.active {
      color: var(--primary-color);
      font-weight: bold;
    }

    .header .auth-buttons a {
      margin-left: 15px;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 25px;
      font-weight: 500;
      transition: var(--transition);
    }

    .header .auth-buttons .login {
      background-color: transparent;
      color: var(--text-color);
      border: 1px solid var(--text-color);
    }

    .header .auth-buttons .login:hover {
      background-color: var(--text-color);
      color: var(--white);
    }

    .header .auth-buttons .signup {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .header .auth-buttons .signup:hover {
      background-color: #388e3c;
      transform: translateY(-2px);
      box-shadow: var(--shadow);
    }

    /* Search Bar Styles */
    .header .search-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      position: relative;
    }

    .header .search-bar input {
      padding: 8px 30px 8px 15px;
      border: 1px solid var(--text-color);
      border-radius: 25px;
      font-size: 0.9em;
      width: 200px;
      transition: var(--transition);
    }

    .header .search-bar input:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
    }

    .header .search-bar .clear-btn {
      position: absolute;
      right: 45px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-color);
      font-size: 1em;
      cursor: pointer;
      display: none;
      transition: var(--transition);
    }

    .header .search-bar .clear-btn:hover {
      color: var(--primary-color);
    }

    .header .search-bar button {
      padding: 8px 15px;
      background-color: var(--primary-color);
      color: var(--white);
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
    }

    .header .search-bar button:hover {
      background-color: #388e3c;
      transform: scale(1.02);
    }

    /* Browse Deals Section */
    .browse-deals {
      padding: 60px 20px;
      text-align: center;
    }

    .browse-deals h2 {
      font-size: 2.5em;
      margin-bottom: 30px;
      position: relative;
    }

    .browse-deals h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .browse-deals .tabs a {
      padding: 10px 25px;
      border-radius: 20px;
      text-decoration: none;
      color: var(--text-color);
      margin: 0 15px;
      font-weight: 500;
      transition: var(--transition);
      cursor: pointer;
    }

    .browse-deals .tabs .active {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .browse-deals .tabs a:hover {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .browse-deals .deals {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .browse-deals .deal {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      text-align: left;
      transition: var(--transition);
      position: relative;
    }

    .browse-deals .deal.hidden {
      display: none;
    }

    .browse-deals .deal:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .browse-deals .deal img {
      width: 100%;
      height: auto;
      border-radius: var(--border-radius) var(--border-radius) 0 0;
      margin-bottom: 10px;
      object-fit: cover;
    }

    .browse-deals .deal .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 15px;
      color: var(--white);
      font-size: 0.85em;
      margin-right: 10px;
      margin-bottom: 10px;
    }

    .browse-deals .deal .discount {
      background-color: #ffca28;
    }

    .browse-deals .deal .days {
      background-color: #ef5350;
    }

    .browse-deals .deal .type {
      background-color: var(--primary-color);
    }

    .browse-deals .deal .pharmacy {
      background-color: #42a5f5;
    }

    .browse-deals .deal p {
      margin: 5px 0;
      font-size: 0.9em;
    }

    .browse-deals .deal .price s {
      color: #888;
      margin-left: 5px;
    }

    .browse-deals .deal button {
      padding: 12px;
      background-color: var(--primary-color);
      color: var(--white);
      border: none;
      border-radius: 25px;
      cursor: pointer;
      width: 100%;
      font-weight: 500;
      margin-top: 10px;
      transition: var(--transition);
    }

    .browse-deals .deal button:hover {
      background-color: #388e3c;
      transform: scale(1.02);
    }

    /* No Results Message */
    .browse-deals .no-results {
      display: none;
      text-align: center;
      font-size: 1.1em;
      color: var(--text-color);
      margin-top: 20px;
      opacity: 0.8;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .header {
        flex-direction: column;
        gap: 15px;
      }

      .header nav {
        flex-direction: column;
        gap: 10px;
      }

      .header .search-bar {
        width: 100%;
        justify-content: center;
      }

      .header .search-bar input {
        width: 70%;
      }

      .header .auth-buttons {
        display: flex;
        gap: 10px;
      }

      .browse-deals .deals {
        grid-template-columns: repeat(2, 1fr);
      }

      .browse-deals .tabs a {
        margin: 5px;
        padding: 8px 15px;
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .header .search-bar input {
        width: 60%;
      }

      .browse-deals .deals {
        grid-template-columns: repeat(1, 1fr);
      }

      .browse-deals .tabs a {
        font-size: 0.9em;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <div class="header">
    <div class="logo">
      <img src="assets/logo.jpg" alt="ResQmart Logo">
      <span>ResQmart</span>
    </div>
    <nav>
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="how-it-works.php">How It Works</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="cart.php" class="active">Cart</a>
      <div class="search-bar">
        <input 
          type="text" 
          id="searchInput" 
          placeholder="Search deals..." 
          aria-label="Search for deals"
        >
        <button 
          class="clear-btn" 
          id="clearButton"
          aria-label="Clear search"
          tabindex="-1"
        >✕</button>
        <button 
          id="searchButton" 
          aria-label="Search"
        >Search</button>
      </div>
    </nav>
    <div class="auth-buttons">
      <?php
      if (isset($_SESSION['user_id'])) {
        echo '<a href="logout.php" class="login">Logout</a>';
      } else {
        echo '<a href="login.php" class="login">Login</a>';
        echo '<a href="signup.php" class="signup">Sign Up</a>';
      }
      ?>
    </div>
  </div>

  <!-- Browse Deals Section -->
  <div class="browse-deals">
    <h2>Browse Deals</h2>
    <div class="tabs">
      <a class="tab-link active" data-category="all">All</a>
      <a class="tab-link" data-category="grocery">Grocery</a>
      <a class="tab-link" data-category="pharmacy">Pharmacy</a>
    </div>
    <div class="deals">
      <!-- Grocery Deals -->
      <div class="deal" data-category="grocery">
        <img src="https://5.imimg.com/data5/XE/SF/MY-10667857/nandini-shubham-gold-milk-500x500.jpg" alt="Amul Milk 500ml">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">53% OFF</span><span class="badge days">1 day</span>
          <p class="location">Koramangala • Supermart</p>
          <p class="item-name">Nandini Milk 500ml</p>
          <p class="price">₹15.00 <s>₹32.00</s></p>
          <p>Expires: 26/04/2025 (in 1 day)</p>
          <p>Stock: 10 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Nandini Milk 500ml', 'Koramangala • Supermart', 15.00, 10, 'https://5.imimg.com/data5/XE/SF/MY-10667857/nandini-shubham-gold-milk-500x500.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://bakingamoment.com/wp-content/uploads/2020/01/IMG_7173-white-bread-2.jpg" alt="Whole Wheat Bread">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">44% OFF</span><span class="badge days">1 day</span>
          <p class="location">Indiranagar • Bakery Express</p>
          <p class="item-name">Whole Wheat Bread</p>
          <p class="price">₹25.00 <s>₹45.00</s></p>
          <p>Expires: 26/04/2025 (in 1 day)</p>
          <p>Stock: 5 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Whole Wheat Bread', 'Indiranagar • Bakery Express', 25.00, 5, 'https://bakingamoment.com/wp-content/uploads/2020/01/IMG_7173-white-bread-2.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://www.bigbasket.com/media/uploads/p/l/40104709_21-fresho-apple-red-delicious-premium.jpg" alt="Fresh Apples (500g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">40% OFF</span><span class="badge days">2 days</span>
          <p class="location">Whitefield • FreshMart</p>
          <p class="item-name">Fresh Apples (500g)</p>
          <p class="price">₹60.00 <s>₹100.00</s></p>
          <p>Expires: 27/04/2025 (in 2 days)</p>
          <p>Stock: 8 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Fresh Apples (500g)', 'Whitefield • FreshMart', 60.00, 8, 'https://www.bigbasket.com/media/uploads/p/l/40104709_21-fresho-apple-red-delicious-premium.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://5.imimg.com/data5/KF/HA/MY-40877686/white-rice-grain-500x500.jpg" alt="Packaged Rice (1kg)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">5 days</span>
          <p class="location">Marathahalli • Grocery Hub</p>
          <p class="item-name">Packaged Rice (1kg)</p>
          <p class="price">₹40.00 <s>₹80.00</s></p>
          <p>Expires: 30/04/2025 (in 5 days)</p>
          <p>Stock: 12 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Packaged Rice (1kg)', 'Marathahalli • Grocery Hub', 40.00, 12, 'https://5.imimg.com/data5/KF/HA/MY-40877686/white-rice-grain-500x500.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://m.media-amazon.com/images/I/613AStmWOKL.jpg" alt="Dairy Yogurt (200g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">3 days</span>
          <p class="location">Bellandur • Dairy Mart</p>
          <p class="item-name">Dairy Yogurt (200g)</p>
          <p class="price">₹25.00 <s>₹50.00</s></p>
          <p>Expires: 28/04/2025 (in 3 days)</p>
          <p>Stock: 15 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Dairy Yogurt (200g)', 'Bellandur • Dairy Mart', 25.00, 15, 'https://m.media-amazon.com/images/I/613AStmWOKL.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://www.delmonte.com/sites/default/files/652340bba4784aaa229ddafbe86ff7ff376abaf6.jpg" alt="Canned Vegetables (400g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">6 days</span>
          <p class="location">Jayanagar • Food Store</p>
          <p class="item-name">Canned Vegetables (400g)</p>
          <p class="price">₹90.00 <s>₹150.00</s></p>
          <p>Expires: 01/05/2025 (in 6 days)</p>
          <p>Stock: 20 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Canned Vegetables (400g)', 'Jayanagar • Food Store', 90.00, 20, 'https://www.delmonte.com/sites/default/files/652340bba4784aaa229ddafbe86ff7ff376abaf6.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://tatvafarms.in/wp-content/uploads/2019/12/p6.jpg" alt="Fresh Bananas (500g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">45% OFF</span><span class="badge days">2 days</span>
          <p class="location">HSR Layout • Fruit Stall</p>
          <p class="item-name">Fresh Bananas (500g)</p>
          <p class="price">₹30.00 <s>₹55.00</s></p>
          <p>Expires: 27/04/2025 (in 2 days)</p>
          <p>Stock: 10 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Fresh Bananas (500g)', 'HSR Layout • Fruit Stall', 30.00, 10, 'https://tatvafarms.in/wp-content/uploads/2019/12/p6.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://unsophisticook.com/wp-content/uploads/2024/05/Plain-Instant-Pot-Pasta-Recipe.jpg" alt="Pasta (500g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">7 days</span>
          <p class="location">Koramangala • Grocery Store</p>
          <p class="item-name">Pasta (500g)</p>
          <p class="price">₹60.00 <s>₹120.00</s></p>
          <p>Expires: 02/05/2025 (in 7 days)</p>
          <p>Stock: 15 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Pasta (500g)', 'Koramangala • Grocery Store', 60.00, 15, 'https://unsophisticook.com/wp-content/uploads/2024/05/Plain-Instant-Pot-Pasta-Recipe.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://m.media-amazon.com/images/I/71vM-znOuDL.jpg" alt="Cheddar Cheese (200g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">48% OFF</span><span class="badge days">3 days</span>
          <p class="location">Indiranagar • Dairy Shop</p>
          <p class="item-name">Cheddar Cheese (200g)</p>
          <p class="price">₹65.00 <s>₹125.00</s></p>
          <p>Expires: 28/04/2025 (in 3 days)</p>
          <p>Stock: 8 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Cheddar Cheese (200g)', 'Indiranagar • Dairy Shop', 65.00, 8, 'https://m.media-amazon.com/images/I/71vM-znOuDL.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://assets.totalfoodservice.co.uk/9/mobile/EGGDL_87509e301cdb8fc3d6eedba8d76431df.jpg" alt="Eggs (6 pcs)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">40% OFF</span><span class="badge days">2 days</span>
          <p class="location">Whitefield • Farm Fresh</p>
          <p class="item-name">Eggs (6 pcs)</p>
          <p class="price">₹15.00 <s>₹25.00</s></p>
          <p>Expires: 27/04/2025 (in 2 days)</p>
          <p>Stock: 20 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Eggs (6 pcs)', 'Whitefield • Farm Fresh', 15.00, 20, 'https://assets.totalfoodservice.co.uk/9/mobile/EGGDL_87509e301cdb8fc3d6eedba8d76431df.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQmSxwz2NckBRb_LsLjTLL0hrtML9wG40G4bg&s" alt="Fresh Potatoes (1kg)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">4 days</span>
          <p class="location">Marathahalli • Veggie Mart</p>
          <p class="item-name">Fresh Potatoes (1kg)</p>
          <p class="price">₹30.00 <s>₹60.00</s></p>
          <p>Expires: 29/04/2025 (in 4 days)</p>
          <p>Stock: 25 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Fresh Potatoes (1kg)', 'Marathahalli • Veggie Mart', 30.00, 25, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQmSxwz2NckBRb_LsLjTLL0hrtML9wG40G4bg&s')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://upload.wikimedia.org/wikipedia/commons/8/89/Tomato_je.jpg" alt="Fresh Tomatoes (500g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">45% OFF</span><span class="badge days">3 days</span>
          <p class="location">Bellandur • Fresh Produce</p>
          <p class="item-name">Fresh Tomatoes (500g)</p>
          <p class="price">₹22.00 <s>₹40.00</s></p>
          <p>Expires: 28/04/2025 (in 3 days)</p>
          <p>Stock: 12 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Fresh Tomatoes (500g)', 'Bellandur • Fresh Produce', 22.00, 12, 'https://upload.wikimedia.org/wikipedia/commons/8/89/Tomato_je.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://www.jiomart.com/images/product/original/490011318/nandini-unsalted-butter-500-g-carton-product-images-o490011318-p490011318-0-202403061535.jpg" alt="Butter (100g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">4 days</span>
          <p class="location">Jayanagar • Dairy Hub</p>
          <p class="item-name">Butter (100g)</p>
          <p class="price">₹30.00 <s>₹60.00</s></p>
          <p>Expires: 29/04/2025 (in 4 days)</p>
          <p>Stock: 10 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Butter (100g)', 'Jayanagar • Dairy Hub', 30.00, 10, 'https://www.jiomart.com/images/product/original/490011318/nandini-unsalted-butter-500-g-carton-product-images-o490011318-p490011318-0-202403061535.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://m.media-amazon.com/images/I/71k1gi24UtL.jpg" alt="Orange Juice (1L)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">48% OFF</span><span class="badge days">5 days</span>
          <p class="location">HSR Layout • Beverage Store</p>
          <p class="item-name">Orange Juice (1L)</p>
          <p class="price">₹52.00 <s>₹100.00</s></p>
          <p>Expires: 30/04/2025 (in 5 days)</p>
          <p>Stock: 15 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Orange Juice (1L)', 'HSR Layout • Beverage Store', 52.00, 15, 'https://m.media-amazon.com/images/I/71k1gi24UtL.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://images-cdn.ubuy.co.in/67cf708b4d048d22b15651ed-oreo-chocolate-sandwich-cookies-baked.jpg" alt="Chocolate Cookies (200g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">6 days</span>
          <p class="location">Koramangala • Snack Stop</p>
          <p class="item-name">Chocolate Cookies (200g)</p>
          <p class="price">₹60.00 <s>₹80.00</s></p>
          <p>Expires: 01/05/2025 (in 6 days)</p>
          <p>Stock: 18 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Chocolate Cookies (200g)', 'Koramangala • Snack Stop', 60.00, 18, 'https://images-cdn.ubuy.co.in/67cf708b4d048d22b15651ed-oreo-chocolate-sandwich-cookies-baked.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://cdn.tridge.com/ontology/product_thumbnails/crisp-and-cluster-breakfast-cereal.jpg" alt="Corn Flakes (500g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">45% OFF</span><span class="badge days">7 days</span>
          <p class="location">Indiranagar • Food Mart</p>
          <p class="item-name">Corn Flakes (500g)</p>
          <p class="price">₹82.00 <s>₹150.50</s></p>
          <p>Expires: 02/05/2025 (in 7 days)</p>
          <p>Stock: 10 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Corn Flakes (500g)', 'Indiranagar • Food Mart', 82.00, 10, 'https://cdn.tridge.com/ontology/product_thumbnails/crisp-and-cluster-breakfast-cereal.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://purenutrition.in/cdn/shop/files/Olive-Pomace-Oil-1L-_FOP_1.jpg?v=1723799877&width=1946" alt="Olive Oil (500ml)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">50% OFF</span><span class="badge days">8 days</span>
          <p class="location">Whitefield • Grocery Plus</p>
          <p class="item-name">Olive Oil (500ml)</p>
          <p class="price">₹150.00 <s>₹300.00</s></p>
          <p>Expires: 03/05/2025 (in 8 days)</p>
          <p>Stock: 12 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Olive Oil (500ml)', 'Whitefield • Grocery Plus', 150.00, 12, 'https://purenutrition.in/cdn/shop/files/Olive-Pomace-Oil-1L-_FOP_1.jpg?v=1723799877&width=1946')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="grocery">
        <img src="https://www.tops.in/cdn/shop/files/StrawberryJam200gFront.jpg?v=1682698363&width=480" alt="Strawberry Jam (300g)">
        <div class="deal-content">
          <span class="badge type">Grocery</span><span class="badge discount">48% OFF</span><span class="badge days">5 days</span>
          <p class="location">Marathahalli • Food Hub</p>
          <p class="item-name">Strawberry Jam (300g)</p>
          <p class="price">₹52.00 <s>₹100.00</s></p>
          <p>Expires: 30/04/2025 (in 5 days)</p>
          <p>Stock: 15 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Strawberry Jam (300g)', 'Marathahalli • Food Hub', 52.00, 15, 'https://www.tops.in/cdn/shop/files/StrawberryJam200gFront.jpg?v=1682698363&width=480')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <!-- Pharmacy Deals -->
      <div class="deal" data-category="pharmacy">
        <img src="https://image.made-in-china.com/2f0j00eonhtSYlAvGs/Vitamin-C-Chewable-Tablet-100mg-500mg-Health-Food-Vitamin-Shinepharm.jpg" alt="Vitamin C Supplements">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">55% OFF</span>
          <p class="location">HSR Layout • MedPlus</p>
          <p class="item-name">Vitamin C Supplements</p>
          <p class="price">₹99.00 <s>₹220.00</s></p>
          <p>Expires: 09/05/2025 (in 14 days)</p>
          <p>Stock: 20 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Vitamin C Supplements', 'HSR Layout • MedPlus', 99.00, 20, 'https://image.made-in-china.com/2f0j00eonhtSYlAvGs/Vitamin-C-Chewable-Tablet-100mg-500mg-Health-Food-Vitamin-Shinepharm.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://www.pharmacyonline.co.uk/uploads/images/products/verylarge/pharmacy-online-paracetamol-soluble-paracetamol-500mg-100-effervescent-soluble-tablets-1603455187paracetamol-soluble-500mg-effervescent.jpg" alt="Paracetamol Tablets (10s)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Koramangala • HealthMart</p>
          <p class="item-name">Paracetamol Tablets (10s)</p>
          <p class="price">₹20.00 <s>₹40.00</s></p>
          <p>Expires: 15/05/2025 (in 20 days)</p>
          <p>Stock: 30 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Paracetamol Tablets (10s)', 'Koramangala • HealthMart', 20.00, 30, 'https://www.pharmacyonline.co.uk/uploads/images/products/verylarge/pharmacy-online-paracetamol-soluble-paracetamol-500mg-100-effervescent-soluble-tablets-1603455187paracetamol-soluble-500mg-effervescent.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://i5.walmartimages.com/seo/Equate-Aloe-Hand-Sanitizer-32-fl-oz_98a47c30-9267-4f9d-974c-f488f69f37a3.73c07a1c57715b39e76865a1be4a538a.jpeg" alt="Hand Sanitizer (100ml)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Indiranagar • PharmaCare</p>
          <p class="item-name">Hand Sanitizer (100ml)</p>
          <p class="price">₹30.00 <s>₹60.00</s></p>
          <p>Expires: 20/05/2025 (in 25 days)</p>
          <p>Stock: 25 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Hand Sanitizer (100ml)', 'Indiranagar • PharmaCare', 30.00, 25, 'https://i5.walmartimages.com/seo/Equate-Aloe-Hand-Sanitizer-32-fl-oz_98a47c30-9267-4f9d-974c-f488f69f37a3.73c07a1c57715b39e76865a1be4a538a.jpeg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://cdn0.woolworths.media/content/wowproductimages/large/125311.jpg" alt="Cough Syrup (100ml)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Whitefield • MediStore</p>
          <p class="item-name">Cough Syrup (100ml)</p>
          <p class="price">₹50.00 <s>₹100.00</s></p>
          <p>Expires: 20/05/2025 (in 25 days)</p>
          <p>Stock: 18 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Cough Syrup (100ml)', 'Whitefield • MediStore', 50.00, 18, 'https://cdn0.woolworths.media/content/wowproductimages/large/125311.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://i.webareacontrol.com/fullimage/1000-X-1000/2/e/226202040593m-ace-elastic-bandage-with-velcro-brand-closure-L.png" alt="Adhesive Bandages (20s)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Bellandur • HealthPlus</p>
          <p class="item-name">Adhesive Bandages (20s)</p>
          <p class="price">₹25.00 <s>₹50.00</s></p>
          <p>Expires: 25/05/2025 (in 30 days)</p>
          <p>Stock: 40 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Adhesive Bandages (20s)', 'Bellandur • HealthPlus', 25.00, 40, 'https://i.webareacontrol.com/fullimage/1000-X-1000/2/e/226202040593m-ace-elastic-bandage-with-velcro-brand-closure-L.png')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://images.heb.com/is/image/HEBGrocery/001609933?fit=constrain,1&wid=800&hei=800&fmt=jpg&qlt=85,0&resMode=sharp2&op_usm=1.75,0.3,2,0" alt="Antacid Tablets (10s)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">45% OFF</span>
          <p class="location">Jayanagar • MediMart</p>
          <p class="item-name">Antacid Tablets (10s)</p>
          <p class="price">₹33.00 <s>₹60.00</s></p>
          <p>Expires: 12/05/2025 (in 17 days)</p>
          <p>Stock: 25 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Antacid Tablets (10s)', 'Jayanagar • MediMart', 33.00, 25, 'https://images.heb.com/is/image/HEBGrocery/001609933?fit=constrain,1&wid=800&hei=800&fmt=jpg&qlt=85,0&resMode=sharp2&op_usm=1.75,0.3,2,0')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://m.media-amazon.com/images/I/81Y52KY2ZHL.AC_SL1500.jpg" alt="Vitamin D Supplements">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Marathahalli • Pharma Hub</p>
          <p class="item-name">Vitamin D Supplements</p>
          <p class="price">₹100.00 <s>₹200.00</s></p>
          <p>Expires: 15/05/2025 (in 20 days)</p>
          <p>Stock: 15 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Vitamin D Supplements', 'Marathahalli • Pharma Hub', 100.00, 15, 'https://m.media-amazon.com/images/I/81Y52KY2ZHL.AC_SL1500.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://m.media-amazon.com/images/I/71imkuWDnqL.jpg" alt="Disposable Face Masks (10s)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">HSR Layout • HealthCare</p>
          <p class="item-name">Disposable Face Masks (10s)</p>
          <p class="price">₹50.00 <s>₹100.00</s></p>
          <p>Expires: 20/05/2025 (in 25 days)</p>
          <p>Stock: 50 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Disposable Face Masks (10s)', 'HSR Layout • HealthCare', 50.00, 50, 'https://m.media-amazon.com/images/I/71imkuWDnqL.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://images.apollo247.in/pub/media/catalog/product/v/o/vol0143_1-may23_2_.jpg" alt="Pain Relief Spray (50g)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">48% OFF</span>
          <p class="location">Koramangala • MediPlus</p>
          <p class="item-name">Pain Relief Spray (50g)</p>
          <p class="price">₹78.00 <s>₹150.00</s></p>
          <p>Expires: 18/05/2025 (in 23 days)</p>
          <p>Stock: 20 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Pain Relief Spray (50g)', 'Koramangala • MediPlus', 78.00, 20, 'https://images.apollo247.in/pub/media/catalog/product/v/o/vol0143_1-may23_2_.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="http://www.cctvkart.com/blog/wp-content/uploads/2020/05/thermometer.jpg" alt="Digital Thermometer">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Indiranagar • Health Store</p>
          <p class="item-name">Digital Thermometer</p>
          <p class="price">₹150.00 <s>₹300.00</s></p>
          <p>Expires: 25/05/2025 (in 30 days)</p>
          <p>Stock: 10 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Digital Thermometer', 'Indiranagar • Health Store', 150.00, 10, 'http://www.cctvkart.com/blog/wp-content/uploads/2020/05/thermometer.jpg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://i5.walmartimages.com/seo/Equate-Allergy-Relief-Tablets-with-Diphenhydramine-Hcl-25mg-Antihistamine-365-Count_918bb62a-bc23-4487-828e-c2bd71240e91.bc7668ec144f01d312f732d32f285357.jpeg" alt="Allergy Relief Tablets (10s)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">45% OFF</span>
          <p class="location">Whitefield • PharmaMart</p>
          <p class="item-name">Allergy Relief Tablets (10s)</p>
          <p class="price">₹44.00 <s>₹80.00</s></p>
          <p>Expires: 12/05/2025 (in 17 days)</p>
          <p>Stock: 15 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Allergy Relief Tablets (10s)', 'Whitefield • PharmaMart', 44.00, 15, 'https://i5.walmartimages.com/seo/Equate-Allergy-Relief-Tablets-with-Diphenhydramine-Hcl-25mg-Antihistamine-365-Count_918bb62a-bc23-4487-828e-c2bd71240e91.bc7668ec144f01d312f732d32f285357.jpeg')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
      <div class="deal" data-category="pharmacy">
        <img src="https://i5.walmartimages.com/asr/28c3c7ca-5edd-40c5-a554-c22e6526f5db.d785021078afef37f602c98c4476c05b.png" alt="Eye Drops (10ml)">
        <div class="deal-content">
          <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">50% OFF</span>
          <p class="location">Bellandur • MediCare</p>
          <p class="item-name">Eye Drops (10ml)</p>
          <p class="price">₹60.00 <s>₹120.00</s></p>
          <p>Expires: 15/05/2025 (in 20 days)</p>
          <p>Stock: 12 left</p>
          <?php if (isset($_SESSION['user_id'])): ?>
            <button onclick="addToCart('Eye Drops (10ml)', 'Bellandur • MediCare', 60.00, 12, 'https://i5.walmartimages.com/asr/28c3c7ca-5edd-40c5-a554-c22e6526f5db.d785021078afef37f602c98c4476c05b.png')">Reserve Item</button>
          <?php else: ?>
            <button onclick="window.location.href='login.php'">Login to Reserve</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <p class="no-results">No results found</p>
  </div>

  <script>
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const clearButton = document.getElementById('clearButton');
    const noResults = document.querySelector('.no-results');

    function filterDeals() {
      const query = searchInput.value.trim().toLowerCase();
      const activeTab = document.querySelector('.tab-link.active');
      const category = activeTab.getAttribute('data-category');
      const deals = document.querySelectorAll('.deal');
      let visibleDeals = 0;

      deals.forEach(deal => {
        const itemName = deal.querySelector('.item-name').textContent.toLowerCase();
        const location = deal.querySelector('.location').textContent.toLowerCase();
        const dealCategory = deal.getAttribute('data-category');
        const matchesSearch = itemName.includes(query) || location.includes(query);
        const matchesCategory = category === 'all' || dealCategory === category;

        if (matchesSearch && matchesCategory) {
          deal.classList.remove('hidden');
          visibleDeals++;
        } else {
          deal.classList.add('hidden');
        }
      });

      noResults.style.display = visibleDeals === 0 ? 'block' : 'none';
    }

    // Show/hide clear button based on input
    searchInput.addEventListener('input', () => {
      clearButton.style.display = searchInput.value.trim() ? 'block' : 'none';
      filterDeals();
    });

    // Trigger search on button click or Enter key
    searchButton.addEventListener('click', filterDeals);
    searchInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        filterDeals();
      }
    });

    // Clear search input and reset deals
    clearButton.addEventListener('click', () => {
      searchInput.value = '';
      clearButton.style.display = 'none';
      filterDeals();
    });

    // Tab filtering functionality
    document.querySelectorAll('.browse-deals .tab-link').forEach(tab => {
      tab.addEventListener('click', () => {
        // Remove active class from all tabs
        document.querySelectorAll('.browse-deals .tab-link').forEach(t => t.classList.remove('active'));
        // Add active class to clicked tab
        tab.classList.add('active');

        // Reset search input and clear button
        searchInput.value = '';
        clearButton.style.display = 'none';

        // Filter deals based on category and current search
        filterDeals();
      });
    });

    // Cart functionality
    function addToCart(name, location, price, stock, image) {
      // Get existing cart from localStorage or initialize empty array
      let cart = JSON.parse(localStorage.getItem('cart')) || [];

      // Check if item already exists in cart
      const existingItem = cart.find(item => item.name === name && item.location === location);
      if (existingItem) {
        // Increase quantity if within stock limit
        if (existingItem.quantity < existingItem.stock) {
          existingItem.quantity += 1;
        } else {
          alert(`Cannot add more ${name}. Only ${existingItem.stock} in stock.`);
          return;
        }
      } else {
        // Add new item with quantity 1
        cart.push({
          name,
          location,
          price,
          stock,
          image,
          quantity: 1
        });
      }

      // Save updated cart to localStorage
      localStorage.setItem('cart', JSON.stringify(cart));
      alert(`${name} added to cart!`);
    }
  </script>
</body>
</html>