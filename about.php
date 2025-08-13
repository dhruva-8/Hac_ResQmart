<?php
     session_start();
     ?>
     <!DOCTYPE html>
     <html lang="en">
     <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>ResQmart - About Us</title>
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

         /* About Section */
         .about-section {
           padding: 60px 20px;
           text-align: center;
           background: linear-gradient(135deg, rgba(230, 243, 230, 0.9), rgba(255, 255, 255, 0.8));
         }

         .about-section h1 {
           font-size: 3em;
           margin-bottom: 20px;
           position: relative;
           animation: fadeIn 1s ease-in-out;
         }

         .about-section h1::after {
           content: '';
           width: 60px;
           height: 3px;
           background-color: var(--primary-color);
           position: absolute;
           bottom: -10px;
           left: 50%;
           transform: translateX(-50%);
         }

         .about-section p {
           font-size: 1.2em;
           max-width: 800px;
           margin: 20px auto;
           opacity: 0.9;
         }

         .about-section .mission, .about-section .vision, .about-section .impact, .about-section .why-choose {
           margin: 40px 0;
           background-color: var(--white);
           padding: 30px;
           border-radius: var(--border-radius);
           box-shadow: var(--shadow);
           transition: var(--transition);
         }

         .about-section .mission:hover, .about-section .vision:hover, .about-section .impact:hover, .about-section .why-choose:hover {
           transform: translateY(-5px);
           box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
         }

         .about-section h2 {
           font-size: 2em;
           margin-bottom: 15px;
         }

         .about-section .impact .stats {
           display: flex;
           justify-content: center;
           gap: 40px;
           margin-top: 20px;
           flex-wrap: wrap;
         }

         .about-section .impact .stats div {
           text-align: center;
           font-size: 1.1em;
           font-weight: 500;
         }

         .about-section .why-choose ul {
           list-style: none;
           margin-top: 20px;
           font-size: 1.1em;
         }

         .about-section .why-choose ul li {
           margin: 10px 0;
           display: flex;
           align-items: center;
           justify-content: center;
         }

         .about-section .why-choose ul li::before {
           content: '✓';
           color: var(--primary-color);
           margin-right: 10px;
           font-weight: bold;
         }

         .about-section .cta {
           margin: 40px 0;
         }

         .about-section .cta a {
           padding: 12px 30px;
           border-radius: 25px;
           text-decoration: none;
           font-weight: 500;
           margin: 0 15px;
           transition: var(--transition);
         }

         .about-section .cta .join {
           background-color: var(--primary-color);
           color: var(--white);
         }

         .about-section .cta .join:hover {
           background-color: #388e3c;
           transform: translateY(-2px);
           box-shadow: var(--shadow);
         }

         .about-section .contact {
           font-size: 1em;
           margin-top: 20px;
         }

         .about-section .contact a {
           color: var(--primary-color);
           text-decoration: none;
           font-weight: 500;
           transition: var(--transition);
         }

         .about-section .contact a:hover {
           color: #388e3c;
           text-decoration: underline;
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

           .about-section h1 {
             font-size: 2em;
           }

           .about-section .impact .stats {
             flex-direction: column;
             gap: 20px;
           }

           .about-section .mission, .about-section .vision, .about-section .impact, .about-section .why-choose {
             padding: 20px;
           }
         }

         @media (max-width: 480px) {
           .header nav a {
             margin: 0 5px;
             font-size: 0.9em;
           }

           .about-section .cta a {
             display: block;
             margin: 10px auto;
             width: 80%;
           }

           .about-section p {
             font-size: 1em;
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
           <a href="about.php" class="active">About</a>
           <a href="how-it-works.php">How It Works</a>
           <a href="dashboard.php">Dashboard</a>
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

       <!-- About Section -->
       <div class="about-section">
         <h1>About ResQmart</h1>
         <p>ResQmart is your go-to platform for saving money and reducing waste by shopping near-expiry groceries and pharmacy items at unbeatable discounts.</p>

         <div class="mission">
           <h2>Our Mission</h2>
           <p>At ResQmart, we’re dedicated to connecting consumers with discounted near-expiry products from local vendors. By doing so, we help you save money while making a positive impact on the planet by reducing food and product waste.</p>
         </div>

         <div class="vision">
           <h2>Our Vision</h2>
           <p>We envision a world where no food or essential product goes to waste. ResQmart strives to make sustainable shopping accessible, affordable, and rewarding for everyone.</p>
         </div>

         <div class="impact">
           <h2>Our Impact</h2>
           <p>Join a growing community that’s making a difference. Together, we’ve achieved:</p>
           <div class="stats">
             <div>500+ <br> Local Vendors</div>
             <div>10K+ <br> Products Rescued</div>
             <div>₹25L <br> Money Saved</div>
             <div>60% <br> Average Discount</div>
           </div>
         </div>

         <div class="why-choose">
           <h2>Why Choose ResQmart?</h2>
           <ul>
             <li>Save up to 60% on groceries and pharmacy essentials.</li>
             <li>Reduce waste by rescuing near-expiry products.</li>
             <li>Support local vendors and businesses in your community.</li>
             <li>Earn eco points with every purchase for rewards and recognition.</li>
           </ul>
         </div>

         <div class="cta">
           <a href="signup.php" class="join">Join ResQmart Today</a>
         </div>

         <div class="contact">
           <p>Have questions? <a href="mailto:support@resqmart.com">Contact us</a> at support@resqmart.com.</p>
         </div>
       </div>
     </body>
     </html>