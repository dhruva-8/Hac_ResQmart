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
    <title>Card Payment - ResQmart</title>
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
        }

        .payment h2 {
            font-size: 2.5em;
            text-align: center;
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
            margin-bottom: 15px;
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

        .payment .location {
            margin-top: 15px;
            font-size: 0.9em;
        }

        .payment .location p {
            margin: 5px 0;
        }

        .payment .location strong {
            font-weight: 500;
        }

        .payment .total {
            text-align: right;
            font-size: 1.2em;
            font-weight: 500;
            margin-top: 15px;
        }

        .payment .payment-form {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .payment .payment-form h3 {
            font-size: 1.3em;
            margin-bottom: 15px;
        }

        .payment .payment-form .form-group {
            margin-bottom: 15px;
        }

        .payment .payment-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .payment .payment-form input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }

        .payment .payment-form .form-row {
            display: flex;
            gap: 15px;
        }

        .payment .payment-form .form-row .form-group {
            flex: 1;
        }

        .payment .payment-form button {
            padding: 15px 30px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            width: 100%;
        }

        .payment .payment-form button:hover {
            background-color: #388e3c;
            transform: scale(1.02);
        }

        .payment .success-message {
            display: none;
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            margin-top: 20px;
        }

        .payment .success-message p {
            font-size: 1.2em;
            font-weight: 500;
            color: var(--primary-color);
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

            .payment .payment-form .form-row {
                flex-direction: column;
                gap: 0;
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

            .payment .payment-form input {
                font-size: 0.9em;
            }

            .payment .success-message p {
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
        <h2>Card Payment</h2>
        <div class="order-summary">
            <h3>Order Summary</h3>
            <div id="order-items"></div>
            <div class="location" id="client-location"></div>
            <div id="order-total" class="total"></div>
        </div>
        <div class="payment-form" id="payment-form">
            <h3>Enter Card Details</h3>
            <div class="form-group">
                <label for="card-number">Card Number</label>
                <input type="text" id="card-number" placeholder="1234 5678 9012 3456" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="expiry">Expiry Date</label>
                    <input type="text" id="expiry" placeholder="MM/YY" required>
                </div>
                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" placeholder="123" required>
                </div>
            </div>
            <div class="form-group">
                <label for="card-name">Name on Card</label>
                <input type="text" id="card-name" placeholder="John Doe" required>
            </div>
            <button onclick="confirmPayment()">Confirm Payment</button>
        </div>
        <div class="success-message" id="success-message">
            <p>Payment Successful! Your order is on the way.</p>
        </div>
    </div>

    <script>
        function renderOrderSummary() {
            const orderItemsDiv = document.getElementById('order-items');
            const orderTotalDiv = document.getElementById('order-total');
            const locationDiv = document.getElementById('client-location');
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const location = JSON.parse(localStorage.getItem('clientLocation')) || {};

            if (cart.length === 0) {
                orderItemsDiv.innerHTML = '<p>Your cart is empty.</p>';
                orderTotalDiv.innerHTML = '';
                locationDiv.innerHTML = '';
                return;
            }

            let total = 0;
            orderItemsDiv.innerHTML = cart.map(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                return `
                    <div class="order-item">
                        <p>${item.name} (x${item.quantity})</p>
                        <p>₹${subtotal.toFixed(2)}</p>
                    </div>
                `;
            }).join('');

            // Format location
            const locationParts = [];
            if (location.houseNo) locationParts.push(`House No. ${location.houseNo}`);
            if (location.flatNo) locationParts.push(`Flat ${location.flatNo}`);
            if (location.street) locationParts.push(location.street);
            if (location.city) locationParts.push(location.city);
            if (location.landmark) locationParts.push(`Near ${location.landmark}`);
            const locationString = locationParts.length > 0 ? locationParts.join(', ') : 'Not provided';
            locationDiv.innerHTML = `<p><strong>Delivery Address:</strong> ${locationString}</p>`;
            orderTotalDiv.innerHTML = `Total: ₹${total.toFixed(2)}`;
        }

        function confirmPayment() {
            const cardNumber = document.getElementById('card-number').value;
            const expiry = document.getElementById('expiry').value;
            const cvv = document.getElementById('cvv').value;
            const cardName = document.getElementById('card-name').value;

            if (!cardNumber || !expiry || !cvv || !cardName) {
                alert('Please fill in all card details.');
                return;
            }

            // Hide payment form and show success message
            document.getElementById('payment-form').style.display = 'none';
            document.getElementById('success-message').style.display = 'block';

            // Clear cart and location, then redirect after 3 seconds
            localStorage.removeItem('cart');
            localStorage.removeItem('clientLocation');
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 3000);
        }

        // Render order summary on page load
        renderOrderSummary();
    </script>
</body>
</html>