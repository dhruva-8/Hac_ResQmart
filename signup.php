<!DOCTYPE html>
     <html lang="en">
     <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>ResQmart - Sign Up</title>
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

         /* Signup Section */
         .signup-section {
           display: flex;
           justify-content: center;
           align-items: center;
           min-height: calc(100vh - 70px);
           padding: 40px 20px;
           background: linear-gradient(135deg, rgba(230, 243, 230, 0.9), rgba(255, 255, 255, 0.8));
         }

         .signup-container {
           background-color: var(--white);
           padding: 40px;
           border-radius: var(--border-radius);
           box-shadow: var(--shadow);
           max-width: 400px;
           width: 100%;
           text-align: center;
           transition: var(--transition);
         }

         .signup-container:hover {
           transform: translateY(-5px);
           box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
         }

         .signup-container h2 {
           font-size: 2em;
           margin-bottom: 20px;
           position: relative;
         }

         .signup-container h2::after {
           content: '';
           width: 60px;
           height: 3px;
           background-color: var(--primary-color);
           position: absolute;
           bottom: -10px;
           left: 50%;
           transform: translateX(-50%);
         }

         .signup-container form {
           display: flex;
           flex-direction: column;
           gap: 15px;
         }

         .signup-container input {
           padding: 12px;
           border: 1px solid #ccc;
           border-radius: 25px;
           font-size: 1em;
           outline: none;
           transition: var(--transition);
         }

         .signup-container input:focus {
           border-color: var(--primary-color);
           box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
         }

         .signup-container button {
           padding: 12px;
           background-color: var(--primary-color);
           color: var(--white);
           border: none;
           border-radius: 25px;
           cursor: pointer;
           font-weight: 500;
           font-size: 1em;
           transition: var(--transition);
         }

         .signup-container button:hover {
           background-color: #388e3c;
           transform: scale(1.02);
         }

         .signup-container p {
           margin-top: 15px;
           font-size: 0.95em;
         }

         .signup-container a {
           color: var(--primary-color);
           text-decoration: none;
           font-weight: 500;
           transition: var(--transition);
         }

         .signup-container a:hover {
           color: #388e3c;
           text-decoration: underline;
         }

         .message {
           margin-top: 15px;
           font-size: 0.95em;
           color: #d32f2f; /* Red for error messages */
         }

         .message.success {
           color: var(--primary-color); /* Green for success messages */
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

           .signup-container {
             padding: 20px;
           }
         }

         @media (max-width: 480px) {
           .header nav a {
             margin: 0 5px;
             font-size: 0.9em;
           }

           .signup-container h2 {
             font-size: 1.5em;
           }

           .signup-container input,
           .signup-container button {
             font-size: 0.9em;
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
           <a href="How-it-works.php">How It Works</a>
         </nav>
         <div class="auth-buttons">
           <a href="login.php" class="login">Login</a>
           <a href="signup.php" class="signup">Sign Up</a>
           <a href="dashboard.php">Dashboard</a>
           <a href="cart.php" class="active">Cart</a>
         </div>
       </div>

       <!-- Signup Section -->
       <div class="signup-section">
         <div class="signup-container">
           <h2>Sign Up for ResQmart</h2>
           <?php
           // Include the database connection
           include 'db_connect.php';

           $message = '';
           $message_class = '';

           if ($_SERVER["REQUEST_METHOD"] == "POST") {
             $full_name = trim($_POST['full_name']);
             $email = trim($_POST['email']);
             $password = trim($_POST['password']);
             $confirm_password = trim($_POST['confirm_password']);

             // Validate inputs
             if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
               $message = "All fields are required.";
               $message_class = '';
             } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
               $message = "Invalid email format.";
               $message_class = '';
             } elseif ($password !== $confirm_password) {
               $message = "Passwords do not match.";
               $message_class = '';
             } elseif (strlen($password) < 6) {
               $message = "Password must be at least 6 characters long.";
               $message_class = '';
             } else {
               // Check if email already exists
               $sql = "SELECT id FROM users WHERE email = ?";
               $stmt = $conn->prepare($sql);
               $stmt->bind_param("s", $email);
               $stmt->execute();
               $stmt->store_result();

               if ($stmt->num_rows > 0) {
                 $message = "Email already exists.";
                 $message_class = '';
               } else {
                 // Hash the password
                 $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                 // Insert user into the database
                 $sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
                 $stmt = $conn->prepare($sql);
                 $stmt->bind_param("sss", $full_name, $email, $hashed_password);

                 if ($stmt->execute()) {
                   $message = "Signup successful! Please login.";
                   $message_class = 'success';
                 } else {
                   $message = "Error: Could not sign up. Please try again.";
                   $message_class = '';
                 }
               }
               $stmt->close();
             }
           }
           $conn->close();
           ?>
           <form method="POST" action="signup.php">
             <input type="text" name="full_name" placeholder="Full Name" required>
             <input type="email" name="email" placeholder="Email" required>
             <input type="password" name="password" placeholder="Password" required>
             <input type="password" name="confirm_password" placeholder="Confirm Password" required>
             <button type="submit">Sign Up</button>
           </form>
           <?php if ($message): ?>
             <p class="message <?php echo $message_class; ?>"><?php echo $message; ?></p>
           <?php endif; ?>
           <p>Already have an account? <a href="login.php">Login</a></p>
         </div>
       </div>
     </body>
     </html>