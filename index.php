<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResQmart</title>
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

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, rgba(230, 243, 230, 0.9), rgba(255, 255, 255, 0.8));
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 15px;
            animation: fadeIn 1s ease-in-out;
        }

        .hero p {
            font-size: 1.2em;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }

        .hero .buttons a {
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            margin: 0 15px;
            transition: var(--transition);
        }

        .hero .buttons .browse {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .hero .buttons .browse:hover {
            background-color: #388e3c;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .hero .buttons .sell {
            background-color: transparent;
            color: var(--text-color);
            border: 1px solid var(--text-color);
        }

        .hero .buttons .sell:hover {
            background-color: var(--text-color);
            color: var(--white);
        }

        .hero .stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .hero .stats div {
            text-align: center;
            font-size: 1.1em;
            font-weight: 500;
        }

        .hero .stats .discount {
            position: absolute;
            right: 40px;
            bottom: 60px;
            background-color: var(--white);
            padding: 10px 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            font-size: 0.9em;
            animation: bounce 2s infinite;
        }

        .hero img {
            max-width: 500px;
            width: 100%;
            margin-top: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .hero img:hover {
            transform: scale(1.02);
        }

        /* How It Works Section */
        .how-it-works {
            padding: 60px 20px;
            text-align: center;
        }

        .how-it-works h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .how-it-works h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .how-it-works .tabs a {
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
            color: var(--text-color);
            margin: 0 15px;
            font-weight: 500;
            transition: var(--transition);
        }

        .how-it-works .tabs .active {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .how-it-works .tabs a:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .how-it-works .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .how-it-works .step {
            background-color: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .how-it-works .step:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .how-it-works .step span {
            display: inline-block;
            width: 50px;
            height: 50px;
            background-color: var(--secondary-color);
            border-radius: 50%;
            line-height: 50px;
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .how-it-works .step h3 {
            font-size: 1.3em;
            margin-bottom: 10px;
        }

        .how-it-works .step p {
            font-size: 0.95em;
            opacity: 0.8;
        }

        /* Browse By Category Section */
        .browse-category {
            padding: 60px 20px;
            text-align: center;
        }

        .browse-category h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .browse-category h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .browse-category .tabs a {
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
            color: var(--text-color);
            margin: 0 15px;
            font-weight: 500;
            transition: var(--transition);
        }

        .browse-category .tabs .active {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .browse-category .tabs a:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .browse-category .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .browse-category .categories.hidden {
            display: none;
        }

        .browse-category .category {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            font-weight: 500;
            text-decoration: none;
            color: var(--text-color);
            transition: var(--transition);
        }

        .browse-category .category:hover {
            background-color: var(--primary-color);
            color: var(--white);
            transform: translateY(-5px);
        }

        /* Featured Deals Section */
        .featured-deals {
            padding: 60px 20px;
            text-align: center;
        }

        .featured-deals h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            position: relative;
        }

        .featured-deals h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .featured-deals .tabs a {
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
            color: var(--text-color);
            margin: 0 15px;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
        }

        .featured-deals .tabs .active {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .featured-deals .tabs a:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .featured-deals .deals {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .featured-deals .deal {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: left;
            transition: var(--transition);
            position: relative;
        }

        .featured-deals .deal.hidden {
            display: none;
        }

        .featured-deals .deal:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .featured-deals .deal img {
            width: 100%;
            height: auto;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .featured-deals .deal .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            color: var(--white);
            font-size: 0.85em;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .featured-deals .deal .discount {
            background-color: #ffca28;
        }

        .featured-deals .deal .days {
            background-color: #ef5350;
        }

        .featured-deals .deal .type {
            background-color: var(--primary-color);
        }

        .featured-deals .deal .pharmacy {
            background-color: #42a5f5;
        }

        .featured-deals .deal p {
            margin: 5px 0;
            font-size: 0.9em;
        }

        .featured-deals .deal .price s {
            color: #888;
            margin-left: 5px;
        }

        .featured-deals .deal button {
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

        .featured-deals .deal button:hover {
            background-color: #388e3c;
            transform: scale(1.02);
        }

        /* Category Links Styling */
        .categories a {
            text-decoration: none;
            color: inherit;
            display: inline-block;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin: 5px;
            background-color: #f9f9f9;
            transition: background-color 0.3s ease;
        }

        .categories a:hover {
            background-color: #e0e0e0;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background-color: var(--white);
            margin-top: 20px;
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

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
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

            .hero h1 {
                font-size: 2em;
            }

            .hero .stats {
                flex-direction: column;
                gap: 20px;
            }

            .hero .stats .discount {
                position: static;
                margin-top: 20px;
            }

            .how-it-works .steps,
            .browse-category .categories,
            .featured-deals .deals {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .hero .buttons a {
                display: block;
                margin: 10px auto;
                width: 80%;
            }

            .how-it-works .tabs a,
            .browse-category .tabs a,
            .featured-deals .tabs a {
                margin: 5px;
                padding: 8px 15px;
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
            <a href="index.php" class="active">Home</a>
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

    <!-- Hero Section -->
    <div class="hero">
        <h1>Save Money, Save the Planet</h1>
        <p>Shop near-expiry groceries and pharmacy items at great discounts. Help reduce waste while getting essentials for less.</p>
        <div class="buttons">
            <a href="browse-deals.php" class="browse">Browse Deals</a>
            <a href="sellasvendor.php" class="sell">Sell as Vendor</a>
        </div>
        <div class="stats">
            <div>500+ <br> Local Vendors</div>
            <div>10K+ <br> Products Rescued</div>
            <div>₹25L <br> Money Saved</div>
            <div class="discount">60% <br> Average Discount <br> On All Products</div>
        </div>
        <img src="assets/hero.jpg" alt="Store Image">
    </div>

    <!-- How It Works Section -->
    <div class="how-it-works">
        <h2>How It Works</h2>
        <div class="tabs">
            <a href="#" class="tab-link active" data-tab="consumer">For Consumers</a>
            <a href="#" class="tab-link" data-tab="vendor">For Vendors</a>
        </div>
        <div class="steps" id="consumer-steps">
            <div class="step">
                <span>1</span>
                <h3>Browse Deals</h3>
                <p>Find great discounts on groceries and pharmacy items nearing expiry date.</p>
            </div>
            <div class="step">
                <span>2</span>
                <h3>Reserve Items</h3>
                <p>Reserve what you want and pick it up from the vendor's location.</p>
            </div>
            <div class="step">
                <span>3</span>
                <h3>Save & Earn Points</h3>
                <p>Get great savings and earn eco points for rewards and recognition.</p>
            </div>
        </div>
        <div class="steps hidden" id="vendor-steps">
            <div class="step">
                <span>1</span>
                <h3>List Products</h3>
                <p>Add near-expiry items to sell quickly via the vendor dashboard.</p>
            </div>
            <div class="step">
                <span>2</span>
                <h3>Reach Customers</h3>
                <p>Showcase deals to eco-conscious shoppers in your area.</p>
            </div>
            <div class="step">
                <span>3</span>
                <h3>Reduce Waste</h3>
                <p>Sell stock before it expires, boosting revenue and sustainability.</p>
            </div>
        </div>
    </div>

    <!-- Browse By Category Section -->
    <div class="browse-category">
        <h2>Browse By Category</h2>
        <div class="tabs">
            <a href="#" class="tab-link active" data-category="grocery">Grocery</a>
            <a href="#" class="tab-link" data-category="pharmacy">Pharmacy</a>
        </div>
        <div class="categories grocery-categories">
            <a href="vegetables.php?category=vegetables" class="category">Vegetables</a>
            <a href="fruits.php?category=fruits" class="category">Fruits</a>
            <a href="dairy.php?category=dairy" class="category">Dairy</a>
            <a href="bakery.php?category=bakery" class="category">Bakery</a>
            <a href="packaged-food.php?category=packaged-food" class="category">Packaged Food</a>
            <a href="drinks.php?category=drinks" class="category">Drinks</a>
        </div>
        <div class="categories pharmacy-categories hidden">
            <a href="ayurvedic-herbal.php?category=ayurvedic-herbal" class="category">Ayurvedic & Herbal</a>
            <a href="baby-care.php?category=baby-care" class="category">Baby Care</a>
            <a href="vitamins-supplements.php?category=vitamins-supplements" class="category">Vitamins & Supplements</a>
            <a href="prescription-medicines.php?category=prescription-medicines" class="category">Prescription Medicines</a>
            <a href="otc-drugs.php?category=otc-drugs" class="category">OTC Drugs</a>
            <a href="first-aid.php?category=first-aid" class="category">First Aid</a>
        </div>
    </div>

    <!-- Featured Deals Section -->
    <div class="featured-deals">
        <h2>Featured Deals</h2>
        <div class="tabs">
            <a class="tab-link active" data-category="all">All</a>
            <a class="tab-link" data-category="grocery">Grocery</a>
            <a class="tab-link" data-category="pharmacy">Pharmacy</a>
        </div>
        <div class="deals">
            <div class="deal" data-category="grocery">
                <img src="https://www.thespruceeats.com/thmb/FzVL8Lm64wxj0S9HATsu_fjDADU=/5184x0/filters:no_upscale():max_bytes(150000):strip_icc()/basmati-rice-in-a-bowl-with-a-spoon-519309138-7ca58970c0914bb9b117d43cb09d7dd8.jpg" alt="Basmati Rice (1kg)">
                <div class="deal-content">
                    <span class="badge type">Grocery</span><span class="badge discount">30% OFF</span><span class="badge days">30 days</span>
                    <p>Koramangala • Supermart</p>
                    <p>Basmati Rice (1kg)</p>
                    <p class="price">₹105.00 <s>₹150.00</s></p>
                    <p>Expires: 25/05/2025 (in 30 days)</p>
                    <p>Stock: 15 left</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="addToCart('Basmati Rice (1kg)', 'Koramangala • Supermart', 105.00, 15, 'https://www.thespruceeats.com/thmb/FzVL8Lm64wxj0S9HATsu_fjDADU=/5184x0/filters:no_upscale():max_bytes(150000):strip_icc()/basmati-rice-in-a-bowl-with-a-spoon-519309138-7ca58970c0914bb9b117d43cb09d7dd8.jpg', this)" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Reserve Basmati Rice">Reserve Item</button>
                    <?php else: ?>
                        <button onclick="window.location.href='login.php'" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Login to Reserve Basmati Rice">Login to Reserve</button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="deal" data-category="grocery">
                <img src="https://arrowheadmills.com/wp-content/uploads/2022/10/red-lentils-1-1024x684.jpg" alt="Red Lentils (1kg)">
                <div class="deal-content">
                    <span class="badge type">Grocery</span><span class="badge discount">25% OFF</span><span class="badge days">45 days</span>
                    <p>Indiranagar • Grocery Hub</p>
                    <p>Red Lentils (1kg)</p>
                    <p class="price">₹90.00 <s>₹120.00</s></p>
                    <p>Expires: 09/06/2025 (in 45 days)</p>
                    <p>Stock: 20 left</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="addToCart('Red Lentils (1kg)', 'Indiranagar • Grocery Hub', 90.00, 20, 'https://arrowheadmills.com/wp-content/uploads/2022/10/red-lentils-1-1024x684.jpg', this)" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Reserve Red Lentils">Reserve Item</button>
                    <?php else: ?>
                        <button onclick="window.location.href='login.php'" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Login to Reserve Red Lentils">Login to Reserve</button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="deal" data-category="pharmacy">
                <img src="https://nestoronline.in/product_image/images/CHANGE/Screenshot%202022-08-30%20092528.png" alt="Vitamin C Supplements">
                <div class="deal-content">
                    <span class="badge type pharmacy">Pharmacy</span><span class="badge discount">55% OFF</span><span class="badge days">14 days</span>
                    <p>HSR Layout • MedPlus</p>
                    <p>Vitamin C Supplements</p>
                    <p class="price">₹99.00 <s>₹220.00</s></p>
                    <p>Expires: 09/05/2025 (in 14 days)</p>
                    <p>Stock: 20 left</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="addToCart('Vitamin C Supplements', 'HSR Layout • MedPlus', 99.00, 20, 'https://nestoronline.in/product_image/images/CHANGE/Screenshot%202022-08-30%20092528.png', this)" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Reserve Vitamin C Supplements">Reserve Item</button>
                    <?php else: ?>
                        <button onclick="window.location.href='login.php'" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Login to Reserve Vitamin C Supplements">Login to Reserve</button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="deal" data-category="grocery">
                <img src="https://t4.ftcdn.net/jpg/05/10/24/65/360_F_510246536_loDDUt3bPGFxO7bUSXNfwNphLE4boAUt.jpg" alt="Turmeric Powder (200g)">
                <div class="deal-content">
                    <span class="badge type">Grocery</span><span class="badge discount">35% OFF</span><span class="badge days">60 days</span>
                    <p>Whitefield • SpiceMart</p>
                    <p>Turmeric Powder (200g)</p>
                    <p class="price">₹52.00 <s>₹80.00</s></p>
                    <p>Expires: 24/06/2025 (in 60 days)</p>
                    <p>Stock: 12 left</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="addToCart('Turmeric Powder (200g)', 'Whitefield • SpiceMart', 52.00, 12, 'https://t4.ftcdn.net/jpg/05/10/24/65/360_F_510246536_loDDUt3bPGFxO7bUSXNfwNphLE4boAUt.jpg', this)" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Reserve Turmeric Powder">Reserve Item</button>
                    <?php else: ?>
                        <button onclick="window.location.href='login.php'" onkeydown="if(event.key === 'Enter') this.click()" aria-label="Login to Reserve Turmeric Powder">Login to Reserve</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 ResQmart. All rights reserved.</p>
    </footer>

    <script>
        // Featured Deals tab filtering
        document.querySelectorAll('.featured-deals .tab-link').forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.featured-deals .tab-link').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const category = tab.getAttribute('data-category');
                document.querySelectorAll('.featured-deals .deal').forEach(deal => {
                    if (category === 'all' || deal.getAttribute('data-category') === category) {
                        deal.classList.remove('hidden');
                    } else {
                        deal.classList.add('hidden');
                    }
                });
            });
        });

        // Browse By Category tab filtering
        document.querySelectorAll('.browse-category .tab-link').forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.browse-category .tab-link').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const category = tab.getAttribute('data-category');
                document.querySelectorAll('.browse-category .categories').forEach(cat => {
                    if (cat.classList.contains(`${category}-categories`)) {
                        cat.classList.remove('hidden');
                    } else {
                        cat.classList.add('hidden');
                    }
                });
            });
        });

        // How It Works tab switching
        document.querySelectorAll('.how-it-works .tab-link').forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.how-it-works .tab-link').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const tabType = tab.getAttribute('data-tab');
                document.querySelectorAll('.how-it-works .steps').forEach(step => {
                    if (step.id === `${tabType}-steps`) {
                        step.classList.remove('hidden');
                    } else {
                        step.classList.add('hidden');
                    }
                });
            });
        });

        // Cart functionality
        function addToCart(name, location, price, stock, image, button) {
            button.disabled = true;
            button.textContent = 'Adding...';

            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const existingItem = cart.find(item => item.name === name && item.location === location);
            if (existingItem) {
                if (existingItem.quantity < existingItem.stock) {
                    existingItem.quantity += 1;
                } else {
                    alert(`Cannot add more ${name}. Only ${existingItem.stock} in stock.`);
                    button.disabled = false;
                    button.textContent = 'Reserve Item';
                    return;
                }
            } else {
                cart.push({
                    name,
                    location,
                    price,
                    stock,
                    image,
                    quantity: 1
                });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            setTimeout(() => {
                alert(`${name} added to cart!`);
                button.disabled = false;
                button.textContent = 'Reserve Item';
            }, 500);
        }
    </script>
</body>
</html>