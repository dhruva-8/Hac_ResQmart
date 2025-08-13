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
    <title>Cart - ResQmart</title>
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

        /* Cart Section */
        .cart {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .cart h2 {
            font-size: 2.5em;
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .cart h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .cart .empty-cart {
            text-align: center;
            font-size: 1.2em;
            color: #888;
        }

        .cart .cart-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--white);
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .cart .cart-table th,
        .cart .cart-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .cart .cart-table th {
            background-color: var(--primary-color);
            color: var(--white);
            font-weight: 500;
        }

        .cart .cart-table td img {
            width: 80px;
            height: auto;
            border-radius: var(--border-radius);
        }

        .cart .cart-table .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart .cart-table .quantity-controls button {
            width: 30px;
            height: 30px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition);
        }

        .cart .cart-table .quantity-controls button:hover {
            background-color: #388e3c;
        }

        .cart .cart-table .remove {
            background-color: #ef5350;
            padding: 8px 15px;
            color: var(--white);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: var(--transition);
        }

        .cart .cart-table .remove:hover {
            background-color: #d32f2f;
        }

        .cart .total {
            text-align: right;
            font-size: 1.5em;
            font-weight: 500;
            margin: 20px 0;
        }

        .cart .payment-options {
            margin: 20px 0;
        }

        .cart .payment-options h3 {
            font-size: 1.3em;
            margin-bottom: 10px;
        }

        .cart .payment-options .option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }

        .cart .payment-options input[type="radio"] {
            accent-color: var(--primary-color);
        }

        .cart .location {
            margin: 20px 0;
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .cart .location h3 {
            font-size: 1.3em;
            margin-bottom: 15px;
        }

        .cart .location .form-group {
            margin-bottom: 15px;
        }

        .cart .location label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .cart .location input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }

        .cart .location .form-row {
            display: flex;
            gap: 15px;
        }

        .cart .location .form-row .form-group {
            flex: 1;
        }

        .cart .checkout {
            text-align: right;
        }

        .cart .checkout button {
            padding: 15px 30px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        .cart .checkout button:hover {
            background-color: #388e3c;
            transform: scale(1.02);
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background-color: var(--white);
            margin-top: 20px;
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

            .cart .cart-table {
                display: block;
                overflow-x: auto;
            }

            .cart .total,
            .cart .checkout {
                text-align: center;
            }

            .cart .location .form-row {
                flex-direction: column;
                gap: 0;
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .cart .cart-table th,
            .cart .cart-table td {
                font-size: 0.9em;
                padding: 10px;
            }

            .cart .cart-table td img {
                width: 60px;
            }

            .cart .location input {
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
            <a href="browse-deals.php">Browse Deals</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="cart.php" class="active">Cart</a>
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

    <!-- Cart Section -->
    <div class="cart">
        <h2>Your Cart</h2>
        <div id="cart-items"></div>
        <div id="cart-total" class="total"></div>
        <div class="payment-options">
            <h3>Select Payment Method</h3>
            <div class="option">
                <input type="radio" name="payment" id="upi" value="UPI" checked>
                <label for="upi">UPI</label>
            </div>
            <div class="option">
                <input type="radio" name="payment" id="card" value="Card">
                <label for="card">Credit/Debit Card</label>
            </div>
            <div class="option">
                <input type="radio" name="payment" id="cash" value="Cash">
                <label for="cash">Cash on Pickup</label>
            </div>
        </div>
        <div class="location">
            <h3>Enter Your Location</h3>
            <div class="form-group">
                <label for="house-no">House No.</label>
                <input type="text" id="house-no" placeholder="e.g., 123">
            </div>
            <div class="form-group">
                <label for="flat-no">Flat No.</label>
                <input type="text" id="flat-no" placeholder="e.g., 4B">
            </div>
            <div class="form-group">
                <label for="street">Street <span style="color: red;">*</span></label>
                <input type="text" id="street" placeholder="e.g., Main Street" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="city">City <span style="color: red;">*</span></label>
                    <input type="text" id="city" placeholder="e.g., Mumbai" required>
                </div>
                <div class="form-group">
                    <label for="landmark">Landmark</label>
                    <input type="text" id="landmark" placeholder="e.g., Near XYZ Mall">
                </div>
            </div>
        </div>
        <div class="checkout">
            <button onclick="proceedToPayment()">Proceed to Payment</button>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 ResQmart. All rights reserved.</p>
    </footer>

    <script>
        function renderCart() {
            const cartItemsDiv = document.getElementById('cart-items');
            const cartTotalDiv = document.getElementById('cart-total');
            let cart = JSON.parse(localStorage.getItem('cart')) || [];

            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<p class="empty-cart">Your cart is empty.</p>';
                cartTotalDiv.innerHTML = '';
                return;
            }

            let total = 0;
            let tableHTML = `
                <table class="cart-table">
                    <tr>
                        <th>Item</th>
                        <th>Details</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
            `;

            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                tableHTML += `
                    <tr>
                        <td><img src="${item.image}" alt="${item.name}"></td>
                        <td>
                            <p><strong>${item.name}</strong></p>
                            <p>${item.location}</p>
                        </td>
                        <td>₹${item.price.toFixed(2)}</td>
                        <td>
                            <div class="quantity-controls">
                                <button onclick="updateQuantity(${index}, -1)">−</button>
                                <span>${item.quantity}</span>
                                <button onclick="updateQuantity(${index}, 1)">+</button>
                            </div>
                        </td>
                        <td>₹${subtotal.toFixed(2)}</td>
                        <td><button class="remove" onclick="removeFromCart(${index})">Remove</button></td>
                    </tr>
                `;
            });

            tableHTML += '</table>';
            cartItemsDiv.innerHTML = tableHTML;
            cartTotalDiv.innerHTML = `Total: ₹${total.toFixed(2)}`;
        }

        function updateQuantity(index, change) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const item = cart[index];
            const newQuantity = item.quantity + change;

            if (newQuantity < 1) {
                cart.splice(index, 1); // Remove item if quantity becomes 0
            } else if (newQuantity > item.stock) {
                alert(`Cannot add more ${item.name}. Only ${item.stock} in stock.`);
                return;
            } else {
                item.quantity = newQuantity;
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function removeFromCart(index) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function proceedToPayment() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }

            const street = document.getElementById('street').value.trim();
            const city = document.getElementById('city').value.trim();
            if (!street || !city) {
                alert('Please fill in the required location fields (Street and City).');
                return;
            }

            const location = {
                houseNo: document.getElementById('house-no').value.trim(),
                flatNo: document.getElementById('flat-no').value.trim(),
                street: street,
                city: city,
                landmark: document.getElementById('landmark').value.trim()
            };

            // Store location in localStorage
            localStorage.setItem('clientLocation', JSON.stringify(location));

            const paymentMethod = document.querySelector('input[name="payment"]:checked').value;
            // Redirect based on payment method
            if (paymentMethod === 'UPI') {
                window.location.href = 'upi-payment.php';
            } else if (paymentMethod === 'Card') {
                window.location.href = 'card-payment.php';
            } else if (paymentMethod === 'Cash') {
                window.location.href = 'cash-payment.php';
            }
        }

        function calculateTotal() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        }

        // Render cart on page load
        renderCart();
    </script>
</body>
</html>