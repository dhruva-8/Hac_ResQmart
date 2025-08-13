<?php
session_start();

// Check if user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>First Aid - ResQmart</title>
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
      background-color: #e6f3e6;
      color: var(--text-color);
      line-height: 1.6;
      padding: 20px;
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

    .header nav a {
      margin: 0 20px;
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

    /* First Aid Section */
    .first-aid {
      padding: 60px 20px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .first-aid h2 {
      font-size: 2.5em;
      margin-bottom: 30px;
      position: relative;
    }

    .first-aid h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .first-aid .deals {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .first-aid .deal {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      text-align: left;
      transition: var(--transition);
      position: relative;
    }

    .first-aid .deal:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .first-aid .deal img {
      width: 100%;
      height: auto;
      border-radius: var(--border-radius) var(--border-radius) 0 0;
      margin-bottom: 10px;
      object-fit: cover;
    }

    .first-aid .deal .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 15px;
      color: var(--white);
      font-size: 0.85em;
      margin-bottom: 10px;
    }

    .first-aid .deal .badge-container {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    .first-aid .deal .discount {
      background-color: #ffca28;
    }

    .first-aid .deal .days {
      background-color: #ef5350;
    }

    .first-aid .deal .type {
      background-color: var(--primary-color);
      margin-right: 10px;
    }

    .first-aid .deal p {
      margin: 5px 0;
      font-size: 0.9em;
    }

    .first-aid .deal .price s {
      color: #888;
      margin-left: 5px;
    }

    .first-aid .deal button {
      padding: 12px;
      background-color: #4caf50;
      color: var(--white);
      border: none;
      border-radius: 25px;
      cursor: pointer;
      width: 100%;
      font-weight: 500;
      margin-top: 10px;
      transition: var(--transition);
    }

    .first-aid .deal button:hover {
      background-color: #388e3c;
      transform: scale(1.02);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .header {
        flex-direction: column;
        gap: 15px;
      }

      .header nav a {
        margin: 0 10px;
      }

      .header .auth-buttons {
        display: flex;
        gap: 10px;
      }

      .first-aid .deals {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .first-aid .deals {
        grid-template-columns: repeat(1, 1fr);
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
      <a href="browse-deals.php">Browse Deals</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="cart.php">Cart</a>
    </nav>
    <div class="auth-buttons">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="login">Logout</a>
      <?php else: ?>
        <a href="login.php" class="login">Login</a>
        <a href="signup.php" class="signup">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- First Aid Section -->
  <div class="first-aid">
    <h2>First Aid</h2>
    <div class="deals">
      <div class="deal">
        <img src="https://rukminim2.flixcart.com/image/850/1000/js4yljk0/adhesive-band-aid/g/4/w/band-aid-tape-water-proof-100-strips-100-pmw-original-imafdqnkfzyntggs.jpeg?q=90&crop=false" alt="Band-Aid Strips (20s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Koramangala • Pharmacy Mart</p>
          <p>Band-Aid Strips (20s)</p>
          <p class="price">₹33.00 <s>₹60.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Band-Aid Strips (20s)', 'Koramangala • Pharmacy Mart', 33.00, 20, 'https://rukminim2.flixcart.com/image/850/1000/js4yljk0/adhesive-band-aid/g/4/w/band-aid-tape-water-proof-100-strips-100-pmw-original-imafdqnkfzyntggs.jpeg?q=90&crop=false', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Band-Aid Strips"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://m.media-amazon.com/images/I/71t3c2JPQeL.jpg" alt="Betadine Solution (100ml)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">12 days</span>
          </div>
          <p>Indiranagar • Medi Store</p>
          <p>Betadine Solution (100ml)</p>
          <p class="price">₹60.00 <s>₹100.00</s></p>
          <p>Expires: 07/05/2025 (in 12 days)</p>
          <p>Stock: 15 left</p>
          <button 
            onclick="addToCart('Betadine Solution (100ml)', 'Indiranagar • Medi Store', 60.00, 15, 'https://m.media-amazon.com/images/I/71t3c2JPQeL.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Betadine Solution"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://shreedashrath.com/wp-content/uploads/2021/04/burnola.jpg" alt="Burnol Cream (20g)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">50% OFF</span>
            <span class="badge days">8 days</span>
          </div>
          <p>HSR Layout • Pharma Hub</p>
          <p>Burnol Cream (20g)</p>
          <p class="price">₹45.00 <s>₹90.00</s></p>
          <p>Expires: 03/05/2025 (in 8 days)</p>
          <p>Stock: 18 left</p>
          <button 
            onclick="addToCart('Burnol Cream (20g)', 'HSR Layout • Pharma Hub', 45.00, 18, 'https://shreedashrath.com/wp-content/uploads/2021/04/burnola.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Burnol Cream"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://www.netmeds.com/images/product-v1/400x400/102099/dettol_antiseptic_liquid_1_ltr_1_2.webp" alt="Dettol Antiseptic Liquid (60ml)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">35% OFF</span>
            <span class="badge days">14 days</span>
          </div>
          <p>Whitefield • Medi Mart</p>
          <p>Dettol Antiseptic Liquid (60ml)</p>
          <p class="price">₹26.00 <s>₹40.00</s></p>
          <p>Expires: 09/05/2025 (in 14 days)</p>
          <p>Stock: 25 left</p>
          <button 
            onclick="addToCart('Dettol Antiseptic Liquid (60ml)', 'Whitefield • Medi Mart', 26.00, 25, 'https://www.netmeds.com/images/product-v1/400x400/102099/dettol_antiseptic_liquid_1_ltr_1_2.webp', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Dettol Antiseptic Liquid"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://d29azk3rh443yy.cloudfront.net/static/Products/cotton-roll-100gm-surgintal.com-001.jpg" alt="Cotton Roll (100g)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">7 days</span>
          </div>
          <p>Marathahalli • Pharmacy Store</p>
          <p>Cotton Roll (100g)</p>
          <p class="price">₹30.00 <s>₹50.00</s></p>
          <p>Expires: 02/05/2025 (in 7 days)</p>
          <p>Stock: 12 left</p>
          <button 
            onclick="addToCart('Cotton Roll (100g)', 'Marathahalli • Pharmacy Store', 30.00, 12, 'https://d29azk3rh443yy.cloudfront.net/static/Products/cotton-roll-100gm-surgintal.com-001.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Cotton Roll"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://www.jiomart.com/images/product/original/rvqlrjl83p/nuvo-medsurg-non-sterile-gauze-dressing-pad-10-pads-product-images-orvqlrjl83p-p602578687-1-202306232118.jpg?im=Resize=(420,420)" alt="Gauze Pads (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Bellandur • Medi Hub</p>
          <p>Gauze Pads (10s)</p>
          <p class="price">₹55.00 <s>₹100.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Gauze Pads (10s)', 'Bellandur • Medi Hub', 55.00, 20, 'https://www.jiomart.com/images/product/original/rvqlrjl83p/nuvo-medsurg-non-sterile-gauze-dressing-pad-10-pads-product-images-orvqlrjl83p-p602578687-1-202306232118.jpg?im=Resize=(420,420)', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Gauze Pads"
          >Reserve Item</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function addToCart(name, location, price, stock, image, button) {
      button.disabled = true;
      button.textContent = 'Adding...';

      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      const existingItem = cart.find(item => item.name === name && item.location === location);
      if (existingItem) {
        if (existingItem.quantity < existingItem.stock) {
          existingItem.quantity += 1;
        } else {
          alert(`Cannot add more ${name}. Only ${existingItem.stock} in stock.`);
          button.disabled = false;
          button.textContent = 'Reserve Item';
          return;
        }
      } else {
        cart.push({
          name,
          location,
          price,
          stock,
          image,
          quantity: 1
        });
      }

      localStorage.setItem('cart', JSON.stringify(cart));
      setTimeout(() => {
        alert(`${name} added to cart!`);
        button.disabled = false;
        button.textContent = 'Reserve Item';
      }, 500);
    }
  </script>
</body>
</html>