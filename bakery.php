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
    <title>Bakery - ResQmart</title>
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

        /* Bakery Section */
        .bakery {
            padding: 60px 20px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .bakery h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .bakery h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .bakery .deals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .bakery .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .bakery .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .bakery .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .bakery .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-bottom: 10px;
        }

        .bakery .deal .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .bakery .deal .discount {
            background-color: #ffca28;
        }

        .bakery .deal .days {
            background-color: #ef5350;
        }

        .bakery .deal .type {
            background-color: var(--primary-color);
            margin-right: 10px;
        }

        .bakery .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .bakery .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .bakery .deal button {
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

        .bakery .deal button:hover {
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

            .bakery .deals {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .bakery .deals {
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

    <!-- Bakery Section -->
    <div class="bakery">
        <h2>Bakery</h2>
        <div class="deals">
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQhAdYu4cUrOUvw3VGtmO8QhSfnasFtTWvpfQ&s" alt="Whole Wheat Bread">
                <div class="deal-content">
                    <span class="badge type">Bakery</span>
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">7 days</span>
                    </div>
                    <p>Koramangala • Bakery Mart</p>
                    <p>Whole Wheat Bread (400g)</p>
                    <p class="price">₹24.00 <s>₹40.00</s></p>
                    <p>Expires: 02/05/2025 (in 7 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('Whole Wheat Bread (400g)', 'Koramangala • Bakery Mart', 24.00, 20, 'https://images.unsplash.com/photo-1598373182133-5244f665bb47?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Whole Wheat Bread"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/71bEWN-aF6L.jpg" alt="Butter Cookies">
                <div class="deal-content">
                    <span class="badge type">Bakery</span>
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">10 days</span>
                    </div>
                    <p>Indiranagar • Sweet Treats</p>
                    <p>Butter Cookies (200g)</p>
                    <p class="price">₹33.00 <s>₹60.00</s></p>
                    <p>Expires: 05/05/2025 (in 10 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Butter Cookies (200g)', 'Indiranagar • Sweet Treats', 33.00, 15, 'https://images.unsplash.com/photo-1606890737304-57bb3ea2a56f?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Butter Cookies"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTZPWlXnev5FiZQCnTvUD-IV_5kGtfaMFP23g&s" alt="Chocolate Cake">
                <div class="deal-content">
                    <span class="badge type">Bakery</span>
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">8 days</span>
                    </div>
                    <p>HSR Layout • Cake Corner</p>
                    <p>Chocolate Cake (500g)</p>
                    <p class="price">₹150.00 <s>₹300.00</s></p>
                    <p>Expires: 03/05/2025 (in 8 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Chocolate Cake (500g)', 'HSR Layout • Cake Corner', 150.00, 12, 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Chocolate Cake"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCOs2ziMvLjMRD-6JKYTl83gRgTXJIzzIfAg&s" alt="Butter Croissant">
                <div class="deal-content">
                    <span class="badge type">Bakery</span>
                    <div class="badge-container">
                        <span class="badge discount">35% OFF</span>
                        <span class="badge days">9 days</span>
                    </div>
                    <p>Whitefield • French Bakery</p>
                    <p>Butter Croissant (2 pcs)</p>
                    <p class="price">₹39.00 <s>₹60.00</s></p>
                    <p>Expires: 04/05/2025 (in 9 days)</p>
                    <p>Stock: 18 left</p>
                    <button 
                        onclick="addToCart('Butter Croissant (2 pcs)', 'Whitefield • French Bakery', 39.00, 18, 'https://images.unsplash.com/photo-1612203985727-74f7e0c9e7a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Butter Croissant"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn=Inno9GcTOunVtG_5boKYi9V76UYfu3oNzWRr6Vlf3ZQ&s" alt="Chocolate Muffins">
                <div class="deal-content">
                    <span class="badge type">Bakery</span>
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">7 days</span>
                    </div>
                    <p>Marathahalli • Muffin House</p>
                    <p>Chocolate Muffins (4 pcs)</p>
                    <p class="price">₹60.00 <s>₹100.00</s></p>
                    <p>Expires: 02/05/2025 (in 7 days)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Chocolate Muffins (4 pcs)', 'Marathahalli • Muffin House', 60.00, 10, 'https://images.unsplash.com/photo-1619709299845-9d379e3c4a2a?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Chocolate Muffins"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://www.bigbasket.com/media/uploads/p/xl/40037465_1-fresho-white-big-bread-slices-safe-preservative-free.jpg" alt="White Bread">
                <div class="deal-content">
                    <span class="badge type">Bakery</span>
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">10 days</span>
                    </div>
                    <p>Bellandur • Bread Basket</p>
                    <p>White Bread (400g)</p>
                    <p class="price">₹21.00 <s>₹40.00</s></p>
                    <p>Expires: 05/05/2025 (in 10 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('White Bread (400g)', 'Bellandur • Bread Basket', 21.00, 20, 'https://images.unsplash.com/photo-1598373182133-5244f665bb47?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve White Bread"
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