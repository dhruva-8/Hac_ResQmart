<?php
session_start();
require_once 'db_connect.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate input
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // Prepare the query to fetch user
        $query = "SELECT id, full_name, password FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                // Verify the password
                if (password_verify($password, $row['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['full_name'] = $row['full_name'];
                    // Redirect to dashboard
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Invalid email or password.";
                }
            } else {
                $error = "Invalid email or password.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Database error: Unable to prepare statement.";
        }
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ResQmart</title>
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
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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

        /* Login Container */
        .login-container {
            background-color: var(--white);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 400px;
            text-align: center;
            margin: auto;
        }

        .login-container h2 {
            font-size: 2em;
            margin-bottom: 20px;
            position: relative;
        }

        .login-container h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        .login-container form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .login-container input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }

        .login-container button {
            padding: 10px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        .login-container button:hover {
            background-color: #388e3c;
            transform: translateY(-2px);
        }

        .error {
            color: #ef5350;
            margin-bottom: 10px;
            font-size: 0.9em;
        }

        .signup-link {
            margin-top: 15px;
        }

        .signup-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background-color: var(--white);
            margin-top: auto;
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

            .login-container {
                margin: 20px;
            }
        }

        @media (max-width: 480px) {
            .header nav a {
                margin: 0 5px;
                font-size: 0.9em;
            }

            .login-container h2 {
                font-size: 1.5em;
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

    <!-- Login Form -->
    <div class="login-container">
        <h2>Login</h2>
        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="signup-link">
            Don't have an account? <a href="signup.php">Sign Up</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 ResQmart. All rights reserved.</p>
    </footer>
</body>
</html>