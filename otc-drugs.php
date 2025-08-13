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
  <title>OTC Drugs - ResQmart</title>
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

    /* OTC Drugs Section */
    .otc-drugs {
      padding: 60px 20px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .otc-drugs h2 {
      font-size: 2.5em;
      margin-bottom: 30px;
      position: relative;
    }

    .otc-drugs h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .otc-drugs .deals {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .otc-drugs .deal {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      text-align: left;
      transition: var(--transition);
      position: relative;
    }

    .otc-drugs .deal:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .otc-drugs .deal img {
      width: 100%;
      height: auto;
      border-radius: var(--border-radius) var(--border-radius) 0 0;
      margin-bottom: 10px;
      object-fit: cover;
    }

    .otc-drugs .deal .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 15px;
      color: var(--white);
      font-size: 0.85em;
      margin-bottom: 10px;
    }

    .otc-drugs .deal .badge-container {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    .otc-drugs .deal .discount {
      background-color: #ffca28;
    }

    .otc-drugs .deal .days {
      background-color: #ef5350;
    }

    .otc-drugs .deal .type {
      background-color: var(--primary-color);
      margin-right: 10px;
    }

    .otc-drugs .deal p {
      margin: 5px 0;
      font-size: 0.9em;
    }

    .otc-drugs .deal .price s {
      color: #888;
      margin-left: 5px;
    }

    .otc-drugs .deal button {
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

    .otc-drugs .deal button:hover {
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

      .otc-drugs .deals {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .otc-drugs .deals {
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

  <!-- OTC Drugs Section -->
  <div class="otc-drugs">
    <h2>OTC Drugs</h2>
    <div class="deals">
      <div class="deal">
        <img src="https://images.apollo247.in/pub/media/catalog/product/d/o/dol0026_1-.jpg?tr=q-80,f-webp,w-400,dpr-3,c-at_max%201200w" alt="Dolo-650 (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Koramangala • Pharmacy Mart</p>
          <p>Dolo-650 (10s)</p>
          <p class="price">₹22.00 <s>₹40.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Dolo-650 (10s)', 'Koramangala • Pharmacy Mart', 22.00, 20, 'https://images.apollo247.in/pub/media/catalog/product/d/o/dol0026_1-.jpg?tr=q-80,f-webp,w-400,dpr-3,c-at_max%201200w', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Dolo-650"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://cdn01.pharmeasy.in/dam/products/049311/crocin-advance-500mg-strip-of-15-tablets-3-1653986116.jpg?dim=480x480&q=75" alt="Crocin 500mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">12 days</span>
          </div>
          <p>Indiranagar • Medi Store</p>
          <p>Crocin 500mg (10s)</p>
          <p class="price">₹18.00 <s>₹30.00</s></p>
          <p>Expires: 07/05/2025 (in 12 days)</p>
          <p>Stock: 15 left</p>
          <button 
            onclick="addToCart('Crocin 500mg (10s)', 'Indiranagar • Medi Store', 18.00, 15, 'https://cdn01.pharmeasy.in/dam/products/049311/crocin-advance-500mg-strip-of-15-tablets-3-1653986116.jpg?dim=480x480&q=75', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Crocin"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://m.media-amazon.com/images/I/61IPu+zLouL.AC_UF1000,1000_QL80.jpg" alt="Vicks VapoRub (25g)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">50% OFF</span>
            <span class="badge days">8 days</span>
          </div>
          <p>HSR Layout • Pharma Hub</p>
          <p>Vicks VapoRub (25g)</p>
          <p class="price">₹45.00 <s>₹90.00</s></p>
          <p>Expires: 03/05/2025 (in 8 days)</p>
          <p>Stock: 18 left</p>
          <button 
            onclick="addToCart('Vicks VapoRub (25g)', 'HSR Layout • Pharma Hub', 45.00, 18, 'https://m.media-amazon.com/images/I/61IPu+zLouL.AC_UF1000,1000_QL80.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Vicks VapoRub"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS47MldKIOaA-k_LvPpCuSU2xgxrqXbKvzxaA&s" alt="Eno Sachet (6s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">35% OFF</span>
            <span class="badge days">14 days</span>
          </div>
          <p>Whitefield • Medi Mart</p>
          <p>Eno Sachet (6s)</p>
          <p class="price">₹39.00 <s>₹60.00</s></p>
          <p>Expires: 09/05/2025 (in 14 days)</p>
          <p>Stock: 25 left</p>
          <button 
            onclick="addToCart('Eno Sachet (6s)', 'Whitefield • Medi Mart', 39.00, 25, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS47MldKIOaA-k_LvPpCuSU2xgxrqXbKvzxaA&s', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Eno Sachet"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://images.apollo247.in/pub/media/catalog/product/S/T/STR0590_1-AUG23_1.jpg?tr=q-80,f-webp,w-400,dpr-3,c-at_max%201200w" alt="Strepsils (8s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">7 days</span>
          </div>
          <p>Marathahalli • Pharmacy Store</p>
          <p>Strepsils (8s)</p>
          <p class="price">₹24.00 <s>₹40.00</s></p>
          <p>Expires: 02/05/2025 (in 7 days)</p>
          <p>Stock: 12 left</p>
          <button 
            onclick="addToCart('Strepsils (8s)', 'Marathahalli • Pharmacy Store', 24.00, 12, 'https://images.apollo247.in/pub/media/catalog/product/S/T/STR0590_1-AUG23_1.jpg?tr=q-80,f-webp,w-400,dpr-3,c-at_max%201200w', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Strepsils"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://cdn01.pharmeasy.in/dam/products_otc/270620/digene-acidity-gas-relief-tablets-15s-mint-flavour-2-1671740678.jpg" alt="Digene Tablets (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Bellandur • Medi Hub</p>
          <p>Digene Tablets (10s)</p>
          <p class="price">₹27.50 <s>₹50.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Digene Tablets (10s)', 'Bellandur • Medi Hub', 27.50, 20, 'https://cdn01.pharmeasy.in/dam/products_otc/270620/digene-acidity-gas-relief-tablets-15s-mint-flavour-2-1671740678.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Digene Tablets"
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