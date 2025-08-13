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
         <title>Dashboard - ResQmart</title>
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

             /* Dashboard Section */
             .dashboard {
                 padding: 60px 20px;
                 text-align: center;
                 background: linear-gradient(135deg, rgba(230, 243, 230, 0.9), rgba(255, 255, 255, 0.8));
             }

             .dashboard h1 {
                 font-size: 3em;
                 margin-bottom: 20px;
                 position: relative;
                 animation: fadeIn 1s ease-in-out;
             }

             .dashboard h1::after {
                 content: '';
                 width: 60px;
                 height: 3px;
                 background-color: var(--primary-color);
                 position: absolute;
                 bottom: -10px;
                 left: 50%;
                 transform: translateX(-50%);
             }

             .dashboard .welcome {
                 font-size: 1.5em;
                 margin-bottom: 30px;
                 color: var(--text-color);
             }

             .dashboard .options {
                 display: flex;
                 justify-content: center;
                 gap: 20px;
                 flex-wrap: wrap;
             }

             .dashboard .option {
                 background-color: var(--white);
                 padding: 20px;
                 border-radius: var(--border-radius);
                 box-shadow: var(--shadow);
                 width: 200px;
                 text-align: center;
                 transition: var(--transition);
             }

             .dashboard .option:hover {
                 transform: translateY(-5px);
                 box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
             }

             .dashboard .option a {
                 text-decoration: none;
                 color: var(--primary-color);
                 font-weight: 500;
                 display: block;
             }

             .dashboard .option a:hover {
                 color: #388e3c;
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

                 .dashboard .options {
                     flex-direction: column;
                     gap: 15px;
                 }

                 .dashboard .option {
                     width: 100%;
                 }
             }

             @media (max-width: 480px) {
                 .header nav a {
                     margin: 0 5px;
                     font-size: 0.9em;
                 }

                 .dashboard h1 {
                     font-size: 2em;
                 }

                 .dashboard .welcome {
                     font-size: 1.2em;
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
                 <a href="dashboard.php" class="active">Dashboard</a>
                 <a href="cart.php" class="active">Cart</a>
             </nav>
             <div class="auth-buttons">
                 <?php
                 if (isset($_SESSION['user_id'])) {
                     echo '<a href="logout.php" class="login">Logout</a>';
                 } else {
                     echo '<a href="login.php" class="login">Login</a>';
                     echo '<a href="signup.php" class="signup">Sign Up</a>';
                 }
                 ?>
             </div>
         </div>

         <!-- Dashboard Section -->
         <div class="dashboard">
             <h1>Welcome to Your Dashboard</h1>
             <div class="welcome">
                 Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! You are now logged in.
             </div>
             <div class="options">
                 <div class="option">
                     <a href="browse-deals.php">Browse Deals</a>
                 </div>
                 <div class="option">
                     <a href="about.php">Learn More About Us</a>
                 </div>
                 <div class="option">
                     <a href="how-it-works.php">How It Works</a>
                 </div>
             </div>
         </div>

         <footer style="text-align: center; padding: 20px; background-color: var(--white); margin-top: 20px;">
             <p>© 2025 ResQmart. All rights reserved.</p>
         </footer>
     </body>
     </html>