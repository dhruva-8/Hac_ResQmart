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
    <title>Packaged Food - ResQmart</title>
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


        /* Packaged Food Section */
        .packaged-food {
            padding: 60px 20px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .packaged-food h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .packaged-food h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .packaged-food .deals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .packaged-food .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .packaged-food .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .packaged-food .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .packaged-food .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-bottom: 10px;
        }

        .packaged-food .deal .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .packaged-food .deal .discount {
            background-color: #ffca28;
        }

        .packaged-food .deal .days {
            background-color: #ef5350;
        }

        .packaged-food .deal .type {
            background-color: var(--primary-color);
            margin-right: 10px;
        }

        .packaged-food .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .packaged-food .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .packaged-food .deal button {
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

        .packaged-food .deal button:hover {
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

            .packaged-food .deals {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .packaged-food .deals {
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

    <!-- Packaged Food Section -->
    <div class="packaged-food">
        <h2>Packaged Food</h2>
        <div class="deals">
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcST9pFFJwgfz1Fkxc39XxUxratpw4tY4NHjeA&s" alt="Canned Beans (400g) from Supermart">
                <div class="deal-content">
                    <span class="badge type">Packaged Food</span>
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">10 days</span>
                    </div>
                    <p>Koramangala • Supermart</p>
                    <p>Canned Beans (400g)</p>
                    <p class="price">₹60.00 <s>₹100.00</s></p>
                    <p>Expires: 05/05/2025 (in 10 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('Canned Beans (400g)', 'Koramangala • Supermart', 60.00, 20, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Canned Beans"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTiPrJhvTAS3IVsyvGsDwstSLI1t0bkqvVYiw&s" alt="Pasta (500g) from Grocery Hub">
                <div class="deal-content">
                    <span class="badge type">Packaged Food</span>
                    <div class="badge-container">
                        <span class="badge discount">35% OFF</span>
                        <span class="badge days">15 days</span>
                    </div>
                    <p>Indiranagar • Grocery Hub</p>
                    <p>Pasta (500g)</p>
                    <p class="price">₹65.00 <s>₹100.00</s></p>
                    <p>Expires: 10/05/2025 (in 15 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Pasta (500g)', 'Indiranagar • Grocery Hub', 65.00, 15, 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Pasta"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTAgqaB1sa1iLcLlRvQf-LpoKkFN6C7o5Qdfw&s" alt="Canned Corn (400g) from Food Store">
                <div class="deal-content">
                    <span class="badge type">Packaged Food</span>
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">8 days</span>
                    </div>
                    <p>HSR Layout • Food Store</p>
                    <p>Canned Corn (400g)</p>
                    <p class="price">₹50.00 <s>₹100.00</s></p>
                    <p>Expires: 03/05/2025 (in 8 days)</p>
                    <p>Stock: 18 left</p>
                    <button 
                        onclick="addToCart('Canned Corn (400g)', 'HSR Layout • Food Store', 50.00, 18, 'https://images.unsplash.com/photo-1598033129183-8b9a83b8729a?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Canned Corn"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRfqjidnSsp4T72aiCbklKci8WFhJoYXCCBHw&s" alt="Instant Noodles (280g) from Snack Mart">
                <div class="deal-content">
                    <span class="badge type">Packaged Food</span>
                    <div class="badge-container">
                        <span class="badge discount">30% OFF</span>
                        <span class="badge days">12 days</span>
                    </div>
                    <p>Whitefield • Snack Mart</p>
                    <p>Instant Noodles (280g)</p>
                    <p class="price">₹35.00 <s>₹50.00</s></p>
                    <p>Expires: 07/05/2025 (in 12 days)</p>
                    <p>Stock: 25 left</p>
                    <button 
                        onclick="addToCart('Instant Noodles (280g)', 'Whitefield • Snack Mart', 35.00, 25, 'https://images.unsplash.com/photo-1612929633738-9f0a3c0d31cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Instant Noodles"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://cdn.cdnparenting.com/articles/2020/02/26163208/Rice-Cracker-Recipe.webp" alt="Rice Crackers (200g) from Snack Stop">
                <div class="deal-content">
                    <span class="badge type">Packaged Food</span>
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">7 days</span>
                    </div>
                    <p>Marathahalli • Snack Stop</p>
                    <p>Rice Crackers (200g)</p>
                    <p class="price">₹55.00 <s>₹100.00</s></p>
                    <p>Expires: 02/05/2025 (in 7 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Rice Crackers (200g)', 'Marathahalli • Snack Stop', 55.00, 12, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Rice Crackers"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://images.immediate.co.uk/production/volatile/sites/30/2022/03/Canned-tuna-02-0181b73.jpg?quality=90&resize=440,400" alt="Canned Tuna (180g) from Food Mart">
                <div class="deal-content">
                    <span class="badge type">Packaged Food</span>
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">14 days</span>
                    </div>
                    <p>Bellandur • Food Mart</p>
                    <p>Canned Tuna (180g)</p>
                    <p class="price">₹90.00 <s>₹150.00</s></p>
                    <p>Expires: 09/05/2025 (in 14 days)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Canned Tuna (180g)', 'Bellandur • Food Mart', 90.00, 10, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Canned Tuna"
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