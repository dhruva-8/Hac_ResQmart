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
    <title>Vegetables - ResQmart</title>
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

        /* Vegetables Section */
        .vegetables {
            padding: 60px 20px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .vegetables h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .vegetables h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .vegetables .deals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .vegetables .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .vegetables .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .vegetables .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .vegetables .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-bottom: 10px;
        }

        .vegetables .deal .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .vegetables .deal .discount {
            background-color: #ffca28;
        }

        .vegetables .deal .days {
            background-color: #ef5350;
        }

        .vegetables .deal .type {
            background-color: var(--primary-color);
            margin-right: 10px;
        }

        .vegetables .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .vegetables .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .vegetables .deal button {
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

        .vegetables .deal button:hover {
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

            .vegetables .deals {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .vegetables .deals {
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
            <a href="browse-deals.php" class="active">Browse Deals</a>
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

    <!-- Vegetables Section -->
    <div class="vegetables">
        <h2>Vegetables</h2>
        <div class="deals">
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/41QKCkQ2A5L.jpg" alt="Fresh Potatoes (1kg) from Veggie Mart">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">4 days</span>
                    </div>
                    <p>Marathahalli • Veggie Mart</p>
                    <p>Fresh Potatoes (1kg)</p>
                    <p class="price">₹30.00 <s>₹60.00</s></p>
                    <p>Expires: 29/04/2025 (in 4 days)</p>
                    <p>Stock: 25 left</p>
                    <button 
                        onclick="addToCart('Fresh Potatoes (1kg)', 'Marathahalli • Veggie Mart', 30.00, 25, 'https://m.media-amazon.com/images/I/41QKCkQ2A5L.jpg', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Potatoes"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBPOsmWqdqjOydNmLiuRGUiK_G0Akvt-3irg&s" alt="Fresh Tomatoes (500g) from Fresh Produce">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Bellandur • Fresh Produce</p>
                    <p>Fresh Tomatoes (500g)</p>
                    <p class="price">₹22.00 <s>₹40.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Fresh Tomatoes (500g)', 'Bellandur • Fresh Produce', 22.00, 12, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBPOsmWqdqjOydNmLiuRGUiK_G0Akvt-3irg&s', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Tomatoes"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://www.delmonte.com/sites/default/files/652340bba4784aaa229ddafbe86ff7ff376abaf6.jpg" alt="Canned Vegetables (400g) from Food Store">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">6 days</span>
                    </div>
                    <p>Jayanagar • Food Store</p>
                    <p>Canned Vegetables (400g)</p>
                    <p class="price">₹20.00 <s>₹40.00</s></p>
                    <p>Expires: 01/05/2025 (in 6 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('Canned Vegetables (400g)', 'Jayanagar • Food Store', 20.00, 20, 'https://www.delmonte.com/sites/default/files/652340bba4784aaa229ddafbe86ff7ff376abaf6.jpg', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Canned Vegetables"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/71S6oQqVa5L.jpg" alt="Fresh Carrots (500g) from Veggie Hub">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Koramangala • Veggie Hub</p>
                    <p>Fresh Carrots (500g)</p>
                    <p class="price">₹50.00 <s>₹100.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Fresh Carrots (500g)', 'Koramangala • Veggie Hub', 50.00, 15, 'https://m.media-amazon.com/images/I/71S6oQqVa5L.jpg', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Carrots"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/71tdN2taTCL.jpg" alt="Fresh Spinach (200g) from Green Mart">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">2 days</span>
                    </div>
                    <p>Indiranagar • Green Mart</p>
                    <p>Fresh Spinach (200g)</p>
                    <p class="price">₹10.00 <s>₹18.50</s></p>
                    <p>Expires: 27/04/2025 (in 2 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('Fresh Spinach (200g)', 'Indiranagar • Green Mart', 10.00, 20, 'https://m.media-amazon.com/images/I/71tdN2taTCL.jpg', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Spinach"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://farmsbazaar.com/image/cache/catalog/farms%20fresh%20images%20/Fresh%20vegetables/Onion/onion%201-700x700.jpg" alt="Fresh Onions (1kg) from Fresh Store">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">4 days</span>
                    </div>
                    <p>Whitefield • Fresh Store</p>
                    <p>Fresh Onions (1kg)</p>
                    <p class="price">₹32.00 <s>₹60.00</s></p>
                    <p>Expires: 29/04/2025 (in 4 days)</p>
                    <p>Stock: 18 left</p>
                    <button 
                        onclick="addToCart('Fresh Onions (1kg)', 'Whitefield • Fresh Store', 32.00, 18, 'https://farmsbazaar.com/image/cache/catalog/farms%20fresh%20images%20/Fresh%20vegetables/Onion/onion%201-700x700.jpg', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Onions"
                    >Reserve Item</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 ResQmart. All rights reserved.</p>
    </footer>

    <script>
        function addToCart(name, location, price, stock, image, button) {
            // Disable button to prevent multiple clicks
            button.disabled = true;
            button.textContent = 'Adding...';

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
                    button.disabled = false;
                    button.textContent = 'Reserve Item';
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
            
            // Simulate delay for loading state
            setTimeout(() => {
                alert(`${name} added to cart!`);
                button.disabled = false;
                button.textContent = 'Reserve Item';
            }, 500);
        }
    </script>
</body>
</html>