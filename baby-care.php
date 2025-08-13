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
  <title>Baby Care - ResQmart</title>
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

    /* Baby Care Section */
    .baby-care {
      padding: 60px 20px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .baby-care h2 {
      font-size: 2.5em;
      margin-bottom: 30px;
      position: relative;
    }

    .baby-care h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .baby-care .deals {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .baby-care .deal {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      text-align: left;
      transition: var(--transition);
      position: relative;
    }

    .baby-care .deal:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .baby-care .deal img {
      width: 100%;
      height: auto;
      border-radius: var(--border-radius) var(--border-radius) 0 0;
      margin-bottom: 10px;
      object-fit: cover;
    }

    .baby-care .deal .badge {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 15px;
      color: var(--white);
      font-size: 0.85em;
      margin-bottom: 10px;
    }

    .baby-care .deal .badge-container {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    .baby-care .deal .discount {
      background-color: #ffca28;
    }

    .baby-care .deal .days {
      background-color: #ef5350;
    }

    .baby-care .deal .type {
      background-color: var(--primary-color);
      margin-right: 10px;
    }

    .baby-care .deal p {
      margin: 5px 0;
      font-size: 0.9em;
    }

    .baby-care .deal .price s {
      color: #888;
      margin-left: 5px;
    }

    .baby-care .deal button {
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

    .baby-care .deal button:hover {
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

      .baby-care .deals {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .baby-care .deals {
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

  <!-- Baby Care Section -->
  <div class="baby-care">
    <h2>Baby Care</h2>
    <div class="deals">
      <div class="deal">
        <img src="https://www.quickpantry.in/cdn/shop/files/MamyPokoPantsLargeSize_9-14kg_Diapers.jpg?v=1732727901" alt="Diapers (30 pcs, Medium)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Koramangala • Baby Mart</p>
          <p>Diapers (30 pcs, Medium)</p>
          <p class="price">₹330.00 <s>₹600.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Diapers (30 pcs, Medium)', 'Koramangala • Baby Mart', 330.00, 20, 'https://www.quickpantry.in/cdn/shop/files/MamyPokoPantsLargeSize_9-14kg_Diapers.jpg?v=1732727901', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Diapers"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://images.apollo247.in/pub/media/catalog/product/H/I/HIM0124_1-JULY23_1.jpg" alt="Baby Wipes (80 pcs)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">12 days</span>
          </div>
          <p>Indiranagar • Baby Store</p>
          <p>Baby Wipes (80 pcs)</p>
          <p class="price">₹120.00 <s>₹200.00</s></p>
          <p>Expires: 07/05/2025 (in 12 days)</p>
          <p>Stock: 15 left</p>
          <button 
            onclick="addToCart('Baby Wipes (80 pcs)', 'Indiranagar • Baby Store', 120.00, 15, 'https://images.apollo247.in/pub/media/catalog/product/H/I/HIM0124_1-JULY23_1.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Baby Wipes"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://m.media-amazon.com/images/I/716YJQn6uQL.jpg" alt="Baby Shampoo (200ml)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">50% OFF</span>
            <span class="badge days">8 days</span>
          </div>
          <p>HSR Layout • Baby Hub</p>
          <p>Baby Shampoo (200ml)</p>
          <p class="price">₹100.00 <s>₹200.00</s></p>
          <p>Expires: 03/05/2025 (in 8 days)</p>
          <p>Stock: 18 left</p>
          <button 
            onclick="addToCart('Baby Shampoo (200ml)', 'HSR Layout • Baby Hub', 100.00, 18, 'https://m.media-amazon.com/images/I/716YJQn6uQL.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Baby Shampoo"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://images.apollo247.in/pub/media/catalog/product/J/O/JOH0030_1-AUG23_1.jpg?tr=q-80,f-webp,w-400,dpr-3,c-at_max%201200w" alt="Baby Lotion (200ml)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">35% OFF</span>
            <span class="badge days">14 days</span>
          </div>
          <p>Whitefield • Baby Care</p>
          <p>Baby Lotion (200ml)</p>
          <p class="price">₹130.00 <s>₹200.00</s></p>
          <p>Expires: 09/05/2025 (in 14 days)</p>
          <p>Stock: 25 left</p>
          <button 
            onclick="addToCart('Baby Lotion (200ml)', 'Whitefield • Baby Care', 130.00, 25, 'https://images.apollo247.in/pub/media/catalog/product/J/O/JOH0030_1-AUG23_1.jpg?tr=q-80,f-webp,w-400,dpr-3,c-at_max%201200w', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Baby Lotion"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://m.media-amazon.com/images/I/81Xg4M7IgGL.jpg" alt="Feeding Bottle (250ml)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">40% OFF</span>
            <span class="badge days">7 days</span>
          </div>
          <p>Marathahalli • Baby Shop</p>
          <p>Feeding Bottle (250ml)</p>
          <p class="price">₹150.00 <s>₹250.00</s></p>
          <p>Expires: 02/05/2025 (in 7 days)</p>
          <p>Stock: 12 left</p>
          <button 
            onclick="addToCart('Feeding Bottle (250ml)', 'Marathahalli • Baby Shop', 150.00, 12, 'https://m.media-amazon.com/images/I/81Xg4M7IgGL.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Feeding Bottle"
          >Reserve Item</button>
        </div>
      </div>
      <div class="deal">
        <img src="https://cloudinary.images-iherb.com/image/upload/f_auto,q_auto:eco/images/gbr/gbr07001/l/30.jpg" alt="Baby Food Cereal (300g)">
        <div class="deal-content">
          <div class="badge-container">
            <span class="badge discount">45% OFF</span>
            <span class="badge days">10 days</span>
          </div>
          <p>Bellandur • Baby Mart</p>
          <p>Baby Food Cereal (300g)</p>
          <p class="price">₹180.00 <s>₹325.00</s></p>
          <p>Expires: 05/05/2025 (in 10 days)</p>
          <p>Stock: 20 left</p>
          <button 
            onclick="addToCart('Baby Food Cereal (300g)', 'Bellandur • Baby Mart', 180.00, 20, 'https://cloudinary.images-iherb.com/image/upload/f_auto,q_auto:eco/images/gbr/gbr07001/l/30.jpg', this)" 
            onkeydown="if(event.key === 'Enter') this.click()"
            aria-label="Reserve Baby Food Cereal"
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