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
    <title>Dairy - ResQmart</title>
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

        /* Dairy Section */
        .dairy {
            padding: 60px 20px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .dairy h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .dairy h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .dairy .deals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .dairy .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .dairy .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .dairy .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .dairy .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-bottom: 10px;
        }

        .dairy .deal .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .dairy .deal .discount {
            background-color: #ffca28;
        }

        .dairy .deal .days {
            background-color: #ef5350;
        }

        .dairy .deal .type {
            background-color: var(--primary-color);
            margin-right: 10px;
        }

        .dairy .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .dairy .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .dairy .deal button {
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

        .dairy .deal button:hover {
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

            .dairy .deals {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .dairy .deals {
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

    <!-- Dairy Section -->
    <div class="dairy">
        <h2>Dairy</h2>
        <div class="deals">
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/71TSXjY7SZL.jpg" alt="Amul Milk (500ml) from Supermart">
                <div class="deal-content">
                    <span class="badge type">Dairy</span>
                    <div class="badge-container">
                        <span class="badge discount">53% OFF</span>
                        <span class="badge days">1 day</span>
                    </div>
                    <p>Koramangala • Supermart</p>
                    <p>Amul Milk (500ml)</p>
                    <p class="price">₹15.00 <s>₹32.00</s></p>
                    <p>Expires: 26/04/2025 (in 1 day)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Amul Milk (500ml)', 'Koramangala • Supermart', 15.00, 10, 'https://images.unsplash.com/photo-1577840049899-5f891b75d2cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Amul Milk"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://highlandfarms.in/cdn/shop/files/Yogurt-Classic.jpg?v=1695213355" alt="Dairy Yogurt (200g) from Dairy Mart">
                <div class="deal-content">
                    <span class="badge type">Dairy</span>
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Bellandur • Dairy Mart</p>
                    <p>Dairy Yogurt (200g)</p>
                    <p class="price">₹25.00 <s>₹50.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Dairy Yogurt (200g)', 'Bellandur • Dairy Mart', 25.00, 15, 'https://images.unsplash.com/photo-1603046891745-5d378e2ae9cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Dairy Yogurt"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://www.foodsmith.in/cdn/shop/files/Mature_Coloured_Cheddar_Cheese_1.png?v=1740635905" alt="Cheddar Cheese (200g) from Dairy Shop">
                <div class="deal-content">
                    <span class="badge type">Dairy</span>
                    <div class="badge-container">
                        <span class="badge discount">48% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Indiranagar • Dairy Shop</p>
                    <p>Cheddar Cheese (200g)</p>
                    <p class="price">₹65.00 <s>₹125.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 8 left</p>
                    <button 
                        onclick="addToCart('Cheddar Cheese (200g)', 'Indiranagar • Dairy Shop', 65.00, 8, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Cheddar Cheese"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://media.istockphoto.com/id/177834117/photo/butter-isolated-on-white.jpg?s=612x612&w=0&k=20&c=wKXNDSvB-tzfT9RPdmKsH2JAGpBv7OISdUmGdegupxg=" alt="Butter (100g) from Dairy Hub">
                <div class="deal-content">
                    <span class="badge type">Dairy</span>
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">4 days</span>
                    </div>
                    <p>Jayanagar • Dairy Hub</p>
                    <p>Butter (100g)</p>
                    <p class="price">₹30.00 <s>₹60.00</s></p>
                    <p>Expires: 29/04/2025 (in 4 days)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Butter (100g)', 'Jayanagar • Dairy Hub', 30.00, 10, 'https://images.unsplash.com/photo-1603048297172-7f4f85938165?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Butter"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://www.vridhistores.com/uploads/2023/Jun/images/16876934538375.jpg" alt="Fresh Paneer (200g) from Dairy Mart">
                <div class="deal-content">
                    <span class="badge type">Dairy</span>
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">2 days</span>
                    </div>
                    <p>Whitefield • Dairy Mart</p>
                    <p>Fresh Paneer (200g)</p>
                    <p class="price">₹44.00 <s>₹80.00</s></p>
                    <p>Expires: 27/04/2025 (in 2 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Fresh Paneer (200g)', 'Whitefield • Dairy Mart', 44.00, 12, 'https://images.unsplash.com/photo-1603048297172-7f4f85938165?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Paneer"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRQmJpFdl_mGt9nPgQb6i8kfRSUeCvzOtwKxg&s" alt="Curd (500g) from Dairy Store">
                <div class="deal-content">
                    <span class="badge type">Dairy</span>
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Marathahalli • Dairy Store</p>
                    <p>Curd (500g)</p>
                    <p class="price">₹25.00 <s>₹50.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Curd (500g)', 'Marathahalli • Dairy Store', 25.00, 15, 'https://images.unsplash.com/photo-1603048297172-7f4f85938165?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Curd"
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