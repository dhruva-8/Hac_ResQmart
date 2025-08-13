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
    <title>Drinks - ResQmart</title>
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

        /* Drinks Section */
        .drinks {
            padding: 60px 20px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .drinks h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .drinks h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .drinks .deals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .drinks .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .drinks .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .drinks .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .drinks .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-bottom: 10px;
        }

        .drinks .deal .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .drinks .deal .discount {
            background-color: #ffca28;
        }

        .drinks .deal .days {
            background-color: #ef5350;
        }

        .drinks .deal .type {
            background-color: var(--primary-color);
            margin-right: 10px;
        }

        .drinks .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .drinks .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .drinks .deal button {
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

        .drinks .deal button:hover {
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

            .drinks .deals {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .drinks .deals {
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

    <!-- Drinks Section -->
    <div class="drinks">
        <h2>Drinks</h2>
        <div class="deals">
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/71zHrg0MPTL.jpg" alt="Orange Juice (1L) from Beverage Mart">
                <div class="deal-content">
                    <span class="badge type">Drinks</span>
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">10 days</span>
                    </div>
                    <p>Koramangala • Beverage Mart</p>
                    <p>Orange Juice (1L)</p>
                    <p class="price">₹80.00 <s>₹120.00</s></p>
                    <p>Expires: 05/05/2025 (in 10 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('Orange Juice (1L)', 'Koramangala • Beverage Mart', 80.00, 20, 'https://images.unsplash.com/photo-1600271886742-f049cd2d1259?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Orange Juice"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/71YBmiSj-cL.jpg" alt="Cola (500ml) from Drink Stop">
                <div class="deal-content">
                    <span class="badge type">Drinks</span>
                    <div class="badge-container">
                        <span class="badge discount">35% OFF</span>
                        <span class="badge days">12 days</span>
                    </div>
                    <p>Indiranagar • Drink Stop</p>
                    <p>Cola (500ml)</p>
                    <p class="price">₹30.00 <s>₹45.00</s></p>
                    <p>Expires: 07/05/2025 (in 12 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Cola (500ml)', 'Indiranagar • Drink Stop', 30.00, 15, 'https://images.unsplash.com/photo-1624551899630-3d1b1c90b8e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Cola"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://www.cardiosmart.org/images/default-source/news-article-images/70545718.jpg?sfvrsn=b5c370e0_2" alt="Milk (1L) from Dairy Hub">
                <div class="deal-content">
                    <span class="badge type">Drinks</span>
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">8 days</span>
                    </div>
                    <p>HSR Layout • Dairy Hub</p>
                    <p>Milk (1L)</p>
                    <p class="price">₹40.00 <s>₹80.00</s></p>
                    <p>Expires: 03/05/2025 (in 8 days)</p>
                    <p>Stock: 18 left</p>
                    <button 
                        onclick="addToCart('Milk (1L)', 'HSR Layout • Dairy Hub', 40.00, 18, 'https://images.unsplash.com/photo-1577840049899-5d891b75d2cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Milk"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://m.media-amazon.com/images/I/51Bp30CR3IL.jpg" alt="Energy Drink (250ml) from Beverage Store">
                <div class="deal-content">
                    <span class="badge type">Drinks</span>
                    <div class="badge-container">
                        <span class="badge discount">30% OFF</span>
                        <span class="badge days">14 days</span>
                    </div>
                    <p>Whitefield • Beverage Store</p>
                    <p>Energy Drink (250ml)</p>
                    <p class="price">₹70.00 <s>₹100.00</s></p>
                    <p>Expires: 09/05/2025 (in 14 days)</p>
                    <p>Stock: 25 left</p>
                    <button 
                        onclick="addToCart('Energy Drink (250ml)', 'Whitefield • Beverage Store', 70.00, 25, 'https://images.unsplash.com/photo-1609194672971-cb3b30d2bc1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Energy Drink"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://3.imimg.com/data3/RB/GE/MY-9669969/apple-juice.png" alt="Apple Juice (1L) from Juice Mart">
                <div class="deal-content">
                    <span class="badge type">Drinks</span>
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">7 days</span>
                    </div>
                    <p>Marathahalli • Juice Mart</p>
                    <p>Apple Juice (1L)</p>
                    <p class="price">₹90.00 <s>₹160.00</s></p>
                    <p>Expires: 02/05/2025 (in 7 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Apple Juice (1L)', 'Marathahalli • Juice Mart', 90.00, 12, 'https://images.unsplash.com/photo-1560806887-1e4cd0b6a084?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Apple Juice"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQc5rD5Dx4cvYSVs0qNteMFhfhRyIvWWZuLKA&s" alt="Lemonade (500ml) from Drink Hub">
                <div class="deal-content">
                    <span class="badge type">Drinks</span>
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">10 days</span>
                    </div>
                    <p>Bellandur • Drink Hub</p>
                    <p>Lemonade (500ml)</p>
                    <p class="price">₹25.00 <s>₹40.00</s></p>
                    <p>Expires: 05/05/2025 (in 10 days)</p>
                    <p>Stock: 20 left</p>
                    <button 
                        onclick="addToCart('Lemonade (500ml)', 'Bellandur • Drink Hub', 25.00, 20, 'https://images.unsplash.com/photo-1622023459113-9b195477d9c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Lemonade"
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