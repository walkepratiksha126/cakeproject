<?php
// Step 1: Connect to MySQL database
$host = "localhost";
$username = "root";
$password = "0995"; 
$database = "cakeshop";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cake Shop Admin Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      box-sizing: border-box;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: linear-gradient(135deg, #fff0f6, #ffe5ef);
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: linear-gradient(180deg, #d63384, #a61e4d);
      padding: 30px 20px;
      color: white;
      box-shadow: 5px 0 15px rgba(0,0,0,0.15);
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      animation: slideIn 1s ease;
    }

    @keyframes slideIn {
      from { transform: translateX(-100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .sidebar h2 {
      font-size: 22px;
      margin-bottom: 30px;
      text-align: center;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .menu a {
      display: block;
      padding: 14px 18px;
      margin: 12px 0;
      border-radius: 10px;
      background: rgba(255,255,255,0.15);
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      letter-spacing: 0.5px;
      transition: 0.4s;
    }

    .menu a:hover {
      background: #fff;
      color: #d63384;
      transform: translateX(10px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    /* Main Content */
    .main-content {
      margin-left: 260px;
      flex-grow: 1;
      padding: 50px;
      animation: fadeUp 1s ease;
    }

    @keyframes fadeUp {
      from { transform: translateY(40px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .main-content h1 {
      font-size: 36px;
      color: #343a40;
      margin-bottom: 15px;
      position: relative;
    }

    .main-content h1::after {
      content: "";
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 100px;
      height: 4px;
      background: #d63384;
      border-radius: 4px;
      animation: expand 1s ease forwards;
    }

    @keyframes expand {
      from { width: 0; }
      to { width: 100px; }
    }

    .main-content p {
      font-size: 18px;
      color: #555;
      margin-bottom: 35px;
    }

    /* Dashboard Cards */
    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .card {
      background: #fff;
      border-radius: 16px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: 0.4s;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: "";
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(214,51,132,0.15), transparent 70%);
      transform: rotate(45deg);
      transition: 0.6s;
    }

    .card:hover::before {
      top: -20%;
      left: -20%;
    }

    .card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }

    .card h3 {
      color: #d63384;
      margin-bottom: 12px;
      font-size: 22px;
    }

    .card p {
      font-size: 16px;
      color: #444;
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #777;
      border-top: 1px solid #eee;
      margin-top: 50px;
      animation: fadeIn 2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
  </style>
</head>
<body>
<div class="sidebar">
  <h2>🍰 Admin Panel</h2>
  <div class="menu">
    <a href="cake_type.php">➕ Add Cake Type</a>
    <a href="cake_product.php">🎂 Add Cake Product</a>
    <a href="ingrediants.php">📋 View Ingredients</a>
    <a href="cake_images.php">📦 View Cake Images</a>
    <a href="#">⚙️ Settings</a>
    <a href="#" style="background:#dc3545;">🚪 Logout</a>
  </div>
</div>

<div class="main-content">
  <h1>Welcome to Cake Shop Admin Dashboard</h1>
  <p>Manage your cake shop with style and ease ✨</p>

  <!-- Dashboard summary cards -->
  <div class="dashboard">
    <div class="card">
      <h3>🎂 Cake Types</h3>
      <p>Organize and add categories</p>
    </div>
    <div class="card">
      <h3>🍰 Products</h3>
      <p>Manage cakes, prices & details</p>
    </div>
    <div class="card">
      <h3>📋 Ingredients</h3>
      <p>Track and update ingredients</p>
    </div>
    <div class="card">
      <h3>📦 Images</h3>
      <p>Maintain cake gallery</p>
    </div>
  </div>

  <footer>© 2025 Cake Shop Admin Panel | Designed with 💖</footer>
</div>
</body>
</html>
