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
  <title>Payment - ResQmart</title>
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

    /* Payment Section */
    .payment {
      padding: 60px 20px;
      max-width: 1200px;
      margin: 0 auto;
      text-align: center;
    }

    .payment h2 {
      font-size: 2.5em;
      margin-bottom: 30px;
      position: relative;
    }

    .payment h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .payment .order-summary {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      margin-bottom: 20px;
    }

    .payment .order-summary h3 {
      font-size: 1.5em;
      margin-bottom: 20px;
    }

    .payment .order-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
    }

    .payment .order-item:last-child {
      border-bottom: none;
    }

    .payment .order-item p {
      margin: 0;
      font-size: 0.9em;
    }

    .payment .total {
      font-weight: bold;
      font-size: 1.2em;
      margin-top: 20px;
      text-align: right;
    }

    .payment .confirmation {
      background-color: var(--white);
      padding: 20px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
    }

    .payment .confirmation p {
      font-size: 1.1em;
      margin-bottom: 20px;
    }

    .payment .confirmation button {
      padding: 12px 30px;
      background-color: var(--primary-color);
      color: var(--white);
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
    }

    .payment .confirmation button:hover {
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

      .payment .order-item {
        flex-direction: column;
        gap: 5px;
      }

      .payment .total {
        text-align: center;
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 0 5px;
        font-size: 0.9em;
      }

      .payment h2 {
        font-size: 2em;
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

  <!-- Payment Section -->
  <div class="payment">
    <h2>Payment</h2>
    <div class="order-summary">
      <h3>Order Summary</h3>
      <div id="orderItems"></div>
      <p class="total" id="orderTotal"></p>
    </div>
    <div class="confirmation">
      <p>Proceed with payment to confirm your order.</p>
      <button onclick="confirmPayment()">Confirm Payment</button>
    </div>
  </div>

  <script>
    function displayOrderSummary() {
      const orderItemsContainer = document.getElementById('orderItems');
      const orderTotalContainer = document.getElementById('orderTotal');
      let cart = JSON.parse(localStorage.getItem('cart')) || [];

      if (cart.length === 0) {
        orderItemsContainer.innerHTML = '<p>Your order is empty.</p>';
        orderTotalContainer.innerHTML = '';
        return;
      }

      let total = 0;
      orderItemsContainer.innerHTML = cart.map(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        return `
          <div class="order-item">
            <p>${item.name} (${item.quantity}x)</p>
            <p>₹${itemTotal.toFixed(2)}</p>
          </div>
        `;
      }).join('');

      orderTotalContainer.innerHTML = `Total: ₹${total.toFixed(2)}`;
    }

    function confirmPayment() {
      // Placeholder for payment processing
      alert('Payment confirmed! Your order has been placed.');
      // Clear cart after payment
      localStorage.removeItem('cart');
      // Redirect to homepage or order confirmation page
      window.location.href = 'index.php';
    }

    // Display order summary on page load
    displayOrderSummary();
  </script>
</body>
</html>
