<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ResQmart - How It Works</title>
  <style>
    /* CSS Variables for Consistent Theming */
    :root {
      --primary-color: #4caf50;
      --secondary-color: #e6f3e6;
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
      background-color: var(--secondary-color);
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

    /* How It Works Section */
    .how-it-works-section {
      padding: 60px 20px;
      text-align: center;
      background: linear-gradient(135deg, rgba(230, 243, 230, 0.9), rgba(255, 255, 255, 0.8));
    }

    .how-it-works-section h1 {
      font-size: 3em;
      margin-bottom: 20px;
      position: relative;
      animation: fadeIn 1s ease-in-out;
    }

    .how-it-works-section h1::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .how-it-works-section p {
      font-size: 1.2em;
      max-width: 800px;
      margin: 20px auto;
      opacity: 0.9;
    }

    .how-it-works-section .tabs {
      margin: 30px 0;
    }

    .how-it-works-section .tabs a {
      padding: 10px 25px;
      border-radius: 20px;
      text-decoration: none;
      color: var(--text-color);
      margin: 0 15px;
      font-weight: 500;
      transition: var(--transition);
      cursor: pointer;
    }

    .how-it-works-section .tabs .active {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .how-it-works-section .tabs a:hover {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .how-it-works-section .steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .how-it-works-section .steps.hidden {
      display: none;
    }

    .how-it-works-section .step {
      background-color: var(--white);
      padding: 30px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .how-it-works-section .step:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .how-it-works-section .step img {
      width: 50px;
      height: 50px;
      margin-bottom: 15px;
    }

    .how-it-works-section .step h3 {
      font-size: 1.3em;
      margin-bottom: 10px;
    }

    .how-it-works-section .step p {
      font-size: 0.95em;
      opacity: 0.8;
      max-width: 100%;
    }

    .how-it-works-section .cta {
      margin: 40px 0;
    }

    .how-it-works-section .cta.hidden {
      display: none;
    }

    .how-it-works-section .cta a {
      padding: 12px 30px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 500;
      margin: 0 15px;
      transition: var(--transition);
    }

    .how-it-works-section .cta .consumer-cta,
    .how-it-works-section .cta .vendor-cta {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .how-it-works-section .cta .consumer-cta:hover,
    .how-it-works-section .cta .vendor-cta:hover {
      background-color: #388e3c;
      transform: translateY(-2px);
      box-shadow: var(--shadow);
    }

    .how-it-works-section .cta .signup-cta,
    .how-it-works-section .cta .learn-cta {
      background-color: transparent;
      color: var(--text-color);
      border: 1px solid var(--text-color);
    }

    .how-it-works-section .cta .signup-cta:hover,
    .how-it-works-section .cta .learn-cta:hover {
      background-color: var(--text-color);
      color: var(--white);
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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

      .how-it-works-section h1 {
        font-size: 2em;
      }

      .how-it-works-section .steps {
        grid-template-columns: 1fr;
      }

      .how-it-works-section .tabs a {
        margin: 5px;
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .how-it-works-section .cta a {
        display: block;
        margin: 10px auto;
        width: 80%;
      }

      .how-it-works-section p {
        font-size: 1em;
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
      <a href="how-it-works.php" class="active">How It Works</a>
      <a href="dashboard.php">Dashboard</a>
      <a href="cart.php">Cart</a>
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

  <!-- How It Works Section -->
  <div class="how-it-works-section">
    <h1>How ResQmart Works</h1>
    <p>Discover how ResQmart makes it easy to save money, reduce waste, and support local vendors by shopping or selling near-expiry products.</p>

    <div class="tabs">
      <a class="tab-link active" data-tab="consumer">For Consumers</a>
      <a class="tab-link" data-tab="vendor">For Vendors</a>
    </div>

    <div class="steps" id="consumer-steps">
      <div class="step">
        <img src="https://img.icons8.com/ios-filled/50/4caf50/search.png" alt="Browse Icon">
        <h3>Browse Deals</h3>
        <p>Find unbeatable discounts on groceries and pharmacy items nearing expiry. Use filters for categories like Dairy or Pharmacy, locations like Koramangala, or discount percentages. Check real-time stock and expiry dates to grab deals like 53% off Amul Milk!</p>
      </div>
      <div class="step">
        <img src="https://img.icons8.com/ios-filled/50/4caf50/shopping-cart.png" alt="Reserve Icon">
        <h3>Reserve Items</h3>
        <p>Reserve your favorite products with a single click after signing in. Get a confirmation code via email or app, then pick up at the vendor’s store (e.g., Supermart in Indiranagar) within 24–48 hours. No upfront payment—pay at pickup!</p>
      </div>
      <div class="step">
        <img src="https://img.icons8.com/ios-filled/50/4caf50/star.png" alt="Points Icon">
        <h3>Save & Earn Points</h3>
        <p>Save up to 60% on every purchase and earn eco points (1 point per ₹10 spent). Redeem points for discounts, free products, or eco-friendly rewards like reusable bags. Your purchases help reduce waste, with over 10K products rescued!</p>
      </div>
    </div>

    <div class="steps hidden" id="vendor-steps">
      <div class="step">
        <img src="https://img.icons8.com/ios-filled/50/4caf50/clipboard.png" alt="List Icon">
        <h3>Sign Up & List Products</h3>
        <p>Join ResQmart and list your near-expiry inventory using our easy dashboard. Add details like product name, discounted price, expiry date, and stock for items like Amul Milk or Vitamin C Supplements. Use bulk uploads for quick setup!</p>
      </div>
      <div class="step">
        <img src="https://img.icons8.com/ios-filled/50/4caf50/megaphone.png" alt="Reach Icon">
        <h3>Reach Eco-Conscious Customers</h3>
        <p>Showcase your deals to 500+ local shoppers searching for discounts. Customers can filter by location or category, and you’ll get instant reservation notifications. Promote with badges like “53% OFF” to attract more sales!</p>
      </div>
      <div class="step">
        <img src="https://img.icons8.com/ios-filled/50/4caf50/recycle.png" alt="Reduce Icon">
        <h3>Reduce Waste & Boost Revenue</h3>
        <p>Sell near-expiry items before they expire, turning potential losses into profits. Track sales and waste reduction in your dashboard. With 10K+ products rescued, you’ll boost revenue and build a sustainable brand!</p>
      </div>
    </div>

    <div class="cta" id="consumer-cta">
      <a href="index.php" class="consumer-cta">Browse Deals Now</a>
      <a href="signup.php" class="signup-cta">Join ResQmart Today</a>
    </div>
    <div class="cta hidden" id="vendor-cta">
      <a href="signup.php" class="vendor-cta">Start Selling Now</a>
      <a href="about.php" class="learn-cta">Learn More About ResQmart</a>
    </div>
  </div>

  <script>
    // Fix JavaScript template literal syntax error
    document.querySelectorAll('.tab-link').forEach(tab => {
      tab.addEventListener('click', () => {
        // Remove active class from all tabs
        document.querySelectorAll('.tab-link').forEach(t => t.classList.remove('active'));
        // Add active class to clicked tab
        tab.classList.add('active');

        // Hide all steps and CTAs
        document.querySelectorAll('.steps, .cta').forEach(el => el.classList.add('hidden'));

        // Show steps and CTA for selected tab
        const tabType = tab.getAttribute('data-tab');
        document.getElementById(`${tabType}-steps`).classList.remove('hidden');
        document.getElementById(`${tabType}-cta`).classList.remove('hidden');
      });
    });
  </script>
</body>
</html>