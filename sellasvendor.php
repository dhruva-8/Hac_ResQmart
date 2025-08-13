<?php
session_start();

// Restrict access to authenticated users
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
  <title>ResQmart - Sell as Vendor</title>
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
      text-decoration: none;
      color: var(--text-color);
      font-weight: 500;
      margin: 0 15px;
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

    /* Vendor Section Styles */
    .vendor-section {
      margin: 40px auto;
      background-color: var(--white);
      padding: 30px;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      max-width: 800px;
      text-align: center;
    }

    .vendor-section h1 {
      font-size: 2.5em;
      margin-bottom: 20px;
    }

    .vendor-section h3 {
      font-size: 1.8em;
      margin-bottom: 20px;
    }

    .vendor-section form {
      display: grid;
      gap: 15px;
      text-align: left;
    }

    .vendor-section form label {
      font-weight: 500;
    }

    .vendor-section form input,
    .vendor-section form select,
    .vendor-section form textarea {
      padding: 10px;
      border: 1px solid var(--text-color);
      border-radius: var(--border-radius);
      font-size: 0.9em;
      width: 100%;
    }

    .vendor-section form input:focus,
    .vendor-section form select:focus,
    .vendor-section form textarea:focus {
      outline: none;
      border-color: var(--primary-color);
    }

    .vendor-section form button {
      padding: 12px;
      background-color: var(--primary-color);
      color: var(--white);
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
    }

    .vendor-section form button:hover {
      background-color: #388e3c;
      transform: scale(1.02);
    }

    .vendor-section .report {
      margin-top: 30px;
    }

    .vendor-section .report table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .vendor-section .report table th,
    .vendor-section .report table td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: left;
      font-size: 0.9em;
    }

    .vendor-section .report table th {
      background-color: var(--secondary-color);
      font-weight: 600;
    }

    .vendor-section .report table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .header {
        flex-direction: column;
        gap: 15px;
      }

      .header nav {
        flex-direction: column;
        gap: 10px;
      }

      .vendor-section {
        margin: 20px;
        padding: 20px;
      }

      .vendor-section form {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 480px) {
      .header nav a {
        margin: 5px;
        font-size: 0.9em;
      }

      .vendor-section h1 {
        font-size: 2em;
      }

      .vendor-section h3 {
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
      <a href="cart.php">Cart</a>
      <a href="vendor.php" class="active">Vendor Dashboard</a>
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

  <!-- Vendor Section -->
  <div class="vendor-section">
    <h1>Sell as Vendor</h1>
    <h3>Add New Product</h3>
    <form id="addProductForm">
      <label for="productName">Product Name</label>
      <input type="text" id="productName" required>
      
      <label for="productCategory">Category</label>
      <select id="productCategory" required>
        <option value="grocery">Grocery</option>
        <option value="pharmacy">Pharmacy</option>
      </select>
      
      <label for="productLocation">Location</label>
      <input type="text" id="productLocation" required>
      
      <label for="productPrice">Original Price (₹)</label>
      <input type="number" id="productPrice" min="0" step="0.01" required>
      
      <label for="productDiscount">Discount (%)</label>
      <input type="number" id="productDiscount" min="0" max="100" required>
      
      <label for="productExpiry">Expiry Date</label>
      <input type="date" id="productExpiry" required>
      
      <label for="productStock">Stock</label>
      <input type="number" id="productStock" min="1" required>
      
      <label for="productImage">Image URL</label>
      <input type="url" id="productImage" required>
      
      <button type="submit">Add Product</button>
    </form>
    <div class="report">
      <h3>Sold/Reserved Items Report</h3>
      <table id="vendorReport">
        <thead>
          <tr>
            <th>Product Name</th>
            <th>Location</th>
            <th>Quantity Reserved</th>
            <th>Total Revenue (₹)</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      console.log('Vendor page loaded');
      const addProductForm = document.getElementById('addProductForm');

      if (!addProductForm) {
        console.error('Add product form not found');
        return;
      }

      // Load report on page load
      updateVendorReport();

      // Handle form submission
      addProductForm.addEventListener('submit', (e) => {
        e.preventDefault();
        addVendorProduct();
      });
    });

    // Add vendor product
    function addVendorProduct() {
      const productName = document.getElementById('productName').value;
      const productCategory = document.getElementById('productCategory').value;
      const productLocation = document.getElementById('productLocation').value;
      const productPrice = parseFloat(document.getElementById('productPrice').value);
      const productDiscount = parseInt(document.getElementById('productDiscount').value);
      const productExpiry = document.getElementById('productExpiry').value;
      const productStock = parseInt(document.getElementById('productStock').value);
      const productImage = document.getElementById('productImage').value;

      if (!productName || !productCategory || !productLocation || isNaN(productPrice) || isNaN(productDiscount) || !productExpiry || isNaN(productStock) || !productImage) {
        alert('Please fill all fields correctly.');
        return;
      }

      const discountedPrice = productPrice * (1 - productDiscount / 100);
      const expiryDate = new Date(productExpiry);
      const today = new Date();
      const daysLeft = Math.ceil((expiryDate - today) / (1000 * 60 * 60 * 24));

      const product = {
        name: productName,
        category: productCategory,
        location: productLocation,
        originalPrice: productPrice,
        discountedPrice: discountedPrice.toFixed(2),
        discount: productDiscount,
        expiry: productExpiry,
        daysLeft: daysLeft,
        stock: productStock,
        image: productImage,
        id: Date.now()
      };

      // Save to localStorage
      let products = JSON.parse(localStorage.getItem('vendorProducts')) || [];
      products.push(product);
      localStorage.setItem('vendorProducts', JSON.stringify(products));

      // Reset form
      document.getElementById('addProductForm').reset();
      alert('Product added successfully! It will appear in Featured Deals on the homepage.');
    }

    // Update vendor report
    function updateVendorReport() {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      const reportBody = document.querySelector('#vendorReport tbody');
      reportBody.innerHTML = '';

      const reportData = {};
      cart.forEach(item => {
        const key = `${item.name}|${item.location}`;
        if (!reportData[key]) {
          reportData[key] = {
            name: item.name,
            location: item.location,
            quantity: 0,
            revenue: 0
          };
        }
        reportData[key].quantity += item.quantity;
        reportData[key].revenue += item.quantity * item.price;
      });

      Object.values(reportData).forEach(data => {
        const row = document.createElement('tr');
        row.innerHTML = `
          <td>${data.name}</td>
          <td>${data.location}</td>
          <td>${data.quantity}</td>
          <td>₹${data.revenue.toFixed(2)}</td>
        `;
        reportBody.appendChild(row);
      });
    }
  </script>
</body>
</html>