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
    <title>Fruits - ResQmart</title>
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

        /* Fruits Section */
        .fruits {
            padding: 60px 20px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .fruits h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .fruits h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .fruits .deals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .fruits .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .fruits .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .fruits .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .fruits .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-bottom: 10px;
        }

        .fruits .deal .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .fruits .deal .discount {
            background-color: #ffca28;
        }

        .fruits .deal .days {
            background-color: #ef5350;
        }

        .fruits .deal .type {
            background-color: var(--primary-color);
            margin-right: 10px;
        }

        .fruits .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .fruits .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .fruits .deal button {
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

        .fruits .deal button:hover {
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

            .fruits .deals {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .fruits .deals {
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

    <!-- Fruits Section -->
    <div class="fruits">
        <h2>Fruits</h2>
        <div class="deals">
            <div class="deal">
                <img src="https://5.imimg.com/data5/AK/RA/MY-68428614/apple.jpg" alt="Fresh Apples (500g) from FreshMart">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">40% OFF</span>
                        <span class="badge days">2 days</span>
                    </div>
                    <p>Whitefield • FreshMart</p>
                    <p>Fresh Apples (500g)</p>
                    <p class="price">₹60.00 <s>₹100.00</s></p>
                    <p>Expires: 27/04/2025 (in 2 days)</p>
                    <p>Stock: 8 left</p>
                    <button 
                        onclick="addToCart('Fresh Apples (500g)', 'Whitefield • FreshMart', 60.00, 8, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Apples"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://cdnasd.countrydelight.in/cdproductimg/new-website/BANANA-PDP.jpg_1723792764773.jpg" alt="Fresh Bananas (500g) from Fruit Stall">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">2 days</span>
                    </div>
                    <p>HSR Layout • Fruit Stall</p>
                    <p>Fresh Bananas (500g)</p>
                    <p class="price">₹30.00 <s>₹55.00</s></p>
                    <p>Expires: 27/04/2025 (in 2 days)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Fresh Bananas (500g)', 'HSR Layout • Fruit Stall', 30.00, 10, 'https://images.unsplash.com/photo-1598033129183-8b9a83b8729a?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Bananas"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://5.imimg.com/data5/EE/ER/MY-27568370/fresh-orange.png" alt="Fresh Oranges (500g) from Fruit Hub">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Koramangala • Fruit Hub</p>
                    <p>Fresh Oranges (500g)</p>
                    <p class="price">₹40.00 <s>₹80.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Fresh Oranges (500g)', 'Koramangala • Fruit Hub', 40.00, 12, 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Oranges"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://kandrafoods.com/wp-content/uploads/2021/05/raw_mango_1_YtlOWt6.jpg" alt="Fresh Mangoes (500g) from Fresh Produce">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">48% OFF</span>
                        <span class="badge days">4 days</span>
                    </div>
                    <p>Indiranagar • Fresh Produce</p>
                    <p>Fresh Mangoes (500g)</p>
                    <p class="price">₹52.00 <s>₹100.00</s></p>
                    <p>Expires: 29/04/2025 (in 4 days)</p>
                    <p>Stock: 15 left</p>
                    <button 
                        onclick="addToCart('Fresh Mangoes (500g)', 'Indiranagar • Fresh Produce', 52.00, 15, 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Mangoes"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0Wld-C_NRpZJdN7ZP-q2wRgVND_H6ZWUyaw&s" alt="Fresh Strawberries (250g) from Fruit Mart">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">3 days</span>
                    </div>
                    <p>Marathahalli • Fruit Mart</p>
                    <p>Fresh Strawberries (250g)</p>
                    <p class="price">₹75.00 <s>₹150.00</s></p>
                    <p>Expires: 28/04/2025 (in 3 days)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Fresh Strawberries (250g)', 'Marathahalli • Fruit Mart', 75.00, 10, 'https://images.unsplash.com/photo-1528825871115-3581a5387919?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Strawberries"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://www.bigbasket.com/media/uploads/p/xxl/40122445_6-fresho-grapes-green-residue-free.jpg" alt="Fresh Grapes (500g) from Fresh Store">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">45% OFF</span>
                        <span class="badge days">2 days</span>
                    </div>
                    <p>Bellandur • Fresh Store</p>
                    <p>Fresh Grapes (500g)</p>
                    <p class="price">₹55.00 <s>₹100.00</s></p>
                    <p>Expires: 27/04/2025 (in 2 days)</p>
                    <p>Stock: 12 left</p>
                    <button 
                        onclick="addToCart('Fresh Grapes (500g)', 'Bellandur • Fresh Store', 55.00, 12, 'https://images.unsplash.com/photo-1517430816045-df4b7de11d1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Grapes"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1RCsaR1epESmxOBUvoI9CbkMjRfhis-Dqxw&s" alt="Fresh Pineapple (1 unit) from Fruit Stop">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">50% OFF</span>
                        <span class="badge days">5 days</span>
                    </div>
                    <p>Jayanagar • Fruit Stop</p>
                    <p>Fresh Pineapple (1 unit)</p>
                    <p class="price">₹60.00 <s>₹120.00</s></p>
                    <p>Expires: 30/04/2025 (in 5 days)</p>
                    <p>Stock: 8 left</p>
                    <button 
                        onclick="addToCart('Fresh Pineapple (1 unit)', 'Jayanagar • Fruit Stop', 60.00, 8, 'https://images.unsplash.com/photo-1601004890684-d8cbf18f86f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Fresh Pineapple"
                    >Reserve Item</button>
                </div>
            </div>
            <div class="deal">
                <img src="https://images.unsplash.com/photo-1582979512210-99b6a53386f9?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Watermelon (1kg) from FreshMart">
                <div class="deal-content">
                    <div class="badge-container">
                        <span class="badge discount">48% OFF</span>
                        <span class="badge days">4 days</span>
                    </div>
                    <p>Whitefield • FreshMart</p>
                    <p>Watermelon (1kg)</p>
                    <p class="price">₹41.60 <s>₹80.00</s></p>
                    <p>Expires: 29/04/2025 (in 4 days)</p>
                    <p>Stock: 10 left</p>
                    <button 
                        onclick="addToCart('Watermelon (1kg)', 'Whitefield • FreshMart', 41.60, 10, 'https://images.unsplash.com/photo-1582979512210-99b6a53386f9?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80', this)" 
                        onkeydown="if(event.key === 'Enter') this.click()"
                        aria-label="Reserve Watermelon"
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