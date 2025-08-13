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
  <title>Prescription Medicines - ResQmart</title>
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

    /* Prescription Medicines Section */
    .prescription-medicines {
      padding: 60px 20px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .prescription-medicines h2 {
      font-size: 2.5em;
      margin-bottom: 30px;
      position: relative;
    }

    .prescription-medicines h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .prescription-medicines .deals {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .prescription-medicines .deal {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      text-align: left;
      transition: var(--transition);
      position: relative;
    }

    .prescription-medicines .deal:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .prescription-medicines .deal img {
      width: 100%;
      height: auto;
      border-radius: var(--border-radius) var(--border-radius) 0 0;
      margin-bottom: 10px;
      object-fit: cover;
    }

    .prescription-medicines .deal .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 15px;
      color: var(--white);
      font-size: 0.85em;
      margin-bottom: 10px;
    }

    .prescription-medicines .deal .badge-container {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    .prescription-medicines .deal .discount {
      background-color: #ffca28;
    }

    .prescription-medicines .deal .days {
      background-color: #ef5350;
    }

    .prescription-medicines .deal .type {
      background-color: var(--primary-color);
      margin-right: 10px;
    }

    .prescription-medicines .deal p {
      margin: 5px 0;
      font-size: 0.9em;
    }

    .prescription-medicines .deal .price s {
      color: #888;
      margin-left: 5px;
    }

    .prescription-medicines .deal button {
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

    .prescription-medicines .deal button:hover {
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

      .prescription-medicines .deals {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .prescription-medicines .deals {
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

  <!-- Prescription Medicines Section -->
  <div class="prescription-medicines">
    <h2>Prescription Medicines</h2>
    <div class="deals">
      <div class="deal">
        <img src="https://5.imimg.com/data5/SELLER/Default/2023/7/330128876/NZ/RO/SC/8264044/ricmox-500-mg.jpg" alt="Amoxicillin 500mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Koramangala • Pharmacy Mart</p>
          <p>Amoxicillin 500mg (10s)</p>
          <p class="price">₹55.00 <s>₹100.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Amoxicillin 500mg (10s)', 'Koramangala • Pharmacy Mart', 55.00, 20, 'https://5.imimg.com/data5/SELLER/Default/2023/7/330128876/NZ/RO/SC/8264044/ricmox-500-mg.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Amoxicillin"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://5.imimg.com/data5/SELLER/Default/2024/2/394651866/XV/CH/GX/39084219/cetirizine-10-mg-tablet.jpg" alt="Cetirizine 10mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">12 days</span>
          </div>
          <p>Indiranagar • Medi Store</p>
          <p>Cetirizine 10mg (10s)</p>
          <p class="price">₹24.00 <s>₹40.00</s></p>
          <p>Expires: 07/05/2025 (in 12 days)</p>
          <p>Stock: 15 left</p>
          <button 
            onclick="addToCart('Cetirizine 10mg (10s)', 'Indiranagar • Medi Store', 24.00, 15, 'https://5.imimg.com/data5/SELLER/Default/2024/2/394651866/XV/CH/GX/39084219/cetirizine-10-mg-tablet.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Cetirizine"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://janaushadhistore.in/wp-content/uploads/Paracetamol-500.jpg" alt="Paracetamol 500mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">50% OFF</span>
            <span class="badge days">8 days</span>
          </div>
          <p>HSR Layout • Pharma Hub</p>
          <p>Paracetamol 500mg (10s)</p>
          <p class="price">₹15.00 <s>₹30.00</s></p>
          <p>Expires: 03/05/2025 (in 8 days)</p>
          <p>Stock: 18 left</p>
          <button 
            onclick="addToCart('Paracetamol 500mg (10s)', 'HSR Layout • Pharma Hub', 15.00, 18, 'https://janaushadhistore.in/wp-content/uploads/Paracetamol-500.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Paracetamol"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://5.imimg.com/data5/SELLER/Default/2022/10/RO/RH/MC/101315720/metformin-500mg-tablet.jpg" alt="Metformin 500mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">35% OFF</span>
            <span class="badge days">14 days</span>
          </div>
          <p>Whitefield • Medi Mart</p>
          <p>Metformin 500mg (10s)</p>
          <p class="price">₹26.00 <s>₹40.00</s></p>
          <p>Expires: 09/05/2025 (in 14 days)</p>
          <p>Stock: 25 left</p>
          <button 
            onclick="addToCart('Metformin 500mg (10s)', 'Whitefield • Medi Mart', 26.00, 25, 'https://5.imimg.com/data5/SELLER/Default/2022/10/RO/RH/MC/101315720/metformin-500mg-tablet.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Metformin"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://ecommerce.genericartmedicine.com/upload/products/product-photo-1602402024104042.jpg" alt="Amlodipine 5mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">7 days</span>
          </div>
          <p>Marathahalli • Pharmacy Store</p>
          <p>Amlodipine 5mg (10s)</p>
          <p class="price">₹30.00 <s>₹50.00</s></p>
          <p>Expires: 02/05/2025 (in 7 days)</p>
          <p>Stock: 12 left</p>
          <button 
            onclick="addToCart('Amlodipine 5mg (10s)', 'Marathahalli • Pharmacy Store', 30.00, 12, 'https://ecommerce.genericartmedicine.com/upload/products/product-photo-1602402024104042.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Amlodipine"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://5.imimg.com/data5/SELLER/Default/2023/6/319597573/MH/NE/SR/135658020/ibuprofen-400-mg-bp-tablets.jpg" alt="Ibuprofen 400mg (10s)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Bellandur • Medi Hub</p>
          <p>Ibuprofen 400mg (10s)</p>
          <p class="price">₹36.00 <s>₹65.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Ibuprofen 400mg (10s)', 'Bellandur • Medi Hub', 36.00, 20, 'https://5.imimg.com/data5/SELLER/Default/2023/6/319597573/MH/NE/SR/135658020/ibuprofen-400-mg-bp-tablets.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Ibuprofen"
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