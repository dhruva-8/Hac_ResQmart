<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResQmart - Reduce Waste, Save More</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="sticky-header">
        <div class="container">
            <h1 class="logo">ResQmart</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="howitworks.php">How It Works</a></li>
                    <li><a href="browse.php">Browse Deals</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="cart.php">Cart (<span id="cart-count">0</span>)</a></li>
                    <?php
                    session_start();
                    if (isset($_SESSION['user'])) {
                        echo '<li><a href="logout.php">Logout</a></li>';
                    } else {
                        echo '<li><a href="login.php">Login/Signup</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h2>Rescue Food & Meds, Reduce Waste</h2>
            <p>Shop near-expiry items at unbeatable discounts and help the planet.</p>
            <div class="stats">
                <div class="stat-item">
                    <h3>500+</h3>
                    <p>Vendors</p>
                </div>
                <div class="stat-item">
                    <h3>10K+</h3>
                    <p>Products Rescued</p>
                </div>
            </div>
            <a href="browse.php" class="btn">Browse Deals</a>
        </div>
    </section>

    <section class="categories">
        <div class="container">
            <h2>Categories</h2>
            <div class="category-grid">
                <div class="category-item">
                    <img src="https://source.unsplash.com/random/300x200/?grocery" alt="Grocery">
                    <h3>Grocery</h3>
                </div>
                <div class="category-item">
                    <img src="https://source.unsplash.com/random/300x200/?pharmacy" alt="Pharmacy">
                    <h3>Pharmacy</h3>
                    <div class="subcategories">
                        <p>Ayurvedic, Baby Care, and more...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="featured-deals">
        <div class="container">
            <h2>Featured Deals</h2>
            <div class="deals-grid">
                <div class="deal-item" data-id="1" data-name="Organic Milk" data-price="2.99" data-discount="50">
                    <img src="https://source.unsplash.com/random/300x200/?milk" alt="Organic Milk">
                    <h3>Organic Milk</h3>
                    <p>Discount: 50%</p>
                    <p>Price: $2.99</p>
                    <button class="reserve-btn">Reserve</button>
                </div>
                <div class="deal-item" data-id="2" data-name="Pain Reliever" data-price="4.49" data-discount="40">
                    <img src="https://source.unsplash.com/random/300x200/?medicine" alt="Pain Reliever">
                    <h3>Pain Reliever</h3>
                    <p>Discount: 40%</p>
                    <p>Price: $4.49</p>
                    <button class="reserve-btn">Reserve</button>
                </div>
                <div class="deal-item" data-id="3" data-name="Baby Diapers" data-price="9.99" data-discount="30">
                    <img src="https://source.unsplash.com/random/300x200/?diapers" alt="Baby Diapers">
                    <h3>Baby Diapers</h3>
                    <p>Discount: 30%</p>
                    <p>Price: $9.99</p>
                    <button class="reserve-btn">Reserve</button>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 ResQmart. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>