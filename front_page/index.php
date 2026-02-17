<?php

$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cake Bliss | Online Cake Shop</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; line-height: 1.6; background: #fff; color: #333; }

    /* Sticky Header */
    header {
      position: sticky; /* changed from fixed to sticky */
      top: 0; left: 0;
      width: 100%; 
      display: flex; 
      justify-content: space-between; 
      align-items: center;
      padding: 10px 50px;
      background: rgba(221, 207, 207, 0.9);
      backdrop-filter: blur(10px);
      z-index: 1000;
    }
    header h1 { 
      font-size: 28px; 
      color: #e91e63; 
      font-weight: bold; 
      font-family: Georgia, serif; 
    }
    nav a { 
      margin-left: 20px; 
      text-decoration: none; 
      font-weight: 500; 
      color: #333; 
      transition: 0.3s; 
    }
    nav a:hover { color: #e91e63; }

    .hero {
      height: 100vh;
      background: url("kit kat cake.jpg") center/cover no-repeat;
      display: flex; 
      justify-content: center; 
      align-items: center;
      text-align: center; 
      color: #141411ff;
      padding: 0 40px;
    }
    .hero h2 { font-size: 40px; margin-bottom: 15px; }
    .hero p { font-size: 20px; margin-bottom: 20px; font-weight: bold; }
    .btn { 
      display: inline-block; 
      padding: 12px 28px; 
      background: #e91e63; 
      color: white; 
      border-radius: 30px; 
      text-decoration: none; 
      font-size: 18px; 
      font-weight: bold; 
      transition: 0.3s; 
    }
    .btn:hover { background: #63b4b1; }

    .categories { padding: 80px 40px; text-align: center; }
    .categories h2 { font-size: 36px; margin-bottom: 40px; color: #c2185b; }

    .cat-grid { 
      display: grid; 
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
      gap: 30px; 
    }
    .cat-card { 
      background: #fff; 
      border-radius: 15px; 
      box-shadow: 0 8px 15px rgba(0,0,0,0.1); 
      transition: 0.3s; 
      text-align: center; 
      cursor: pointer; 
    }
    .cat-card:hover { transform: translateY(-8px); }
    .cat-card img { 
      width: 100%; 
      height: 220px; 
      object-fit: cover; 
      border-radius: 15px 15px 0 0; 
    }
    .cat-card h3 { 
      padding: 15px; 
      background: #ffe6f0; 
      color: #e91e63; 
      margin: 0; 
      border-radius: 0 0 15px 15px; 
    }

    .about { 
      background: #fff0f6; 
      padding: 40px 20px; 
      text-align: center; 
    }
    .about h2 { color: #c2185b; margin-bottom: 20px; }
    .about p { max-width: 700px; margin: auto; font-size: 18px; color: #555; }

    footer { 
      background: #e91e63; 
      color: white; 
      text-align: center; 
      padding: 20px; 
    }
    footer p { margin: 0; }
  </style>
</head>
<body>
  <!-- Navbar -->
 <header>
  <h1>🍰 Cake Bliss</h1>
  <nav>
    <a href="#"><u>Home</u></a>
    <a href="#categories"><u>Categories</u></a>
    <a href="#about"><u>About</u></a>
    <a href="#contact"><u>Contact</u></a>

    <?php
    session_start();
    if (isset($_SESSION['user_id'])) {
        echo '<a href="login.php"><u>Logout</u></a>';
    } else {
        echo '<a href="login.php"><u>Login</u></a>';
    }
    ?>

    <a href="my_orders.php"><u>My Orders</u></a>

    <a href="cart_page.php" style="position:relative;">
      <i class="fa-solid fa-cart-shopping"></i>
      <u>🛒 My Cart</u>
    </a>
  </nav>
</header>


  <!-- Hero -->
  <section class="hero">
    <div>
      <h2>FIND YOUR WONDER THEME CAKES</h2>
      <p>Freshly baked cakes, made with love and delivered with care.</p>
      <a href="#categories" class="btn">Shop Now</a>
    </div>
  </section>

  <!-- Categories -->
  <section class="categories" id="categories">
    <h2>Our Cake Categories</h2>
    <div class="cat-grid">
      <?php
    
      if (!$conn) {
          die("Database connection failed");
      }
      $sql_types = "SELECT * FROM cake_type ORDER BY cake_type_id";
      $res_types = $conn->query($sql_types);
      if (!$res_types) {
          die("Query failed: " . $conn->error);
      }
      if ($res_types->num_rows > 0) {
          while ($type = $res_types->fetch_assoc()) {
              $type_id = isset($type['cake_type_id']) ? $type['cake_type_id'] : 0;
              $name = isset($type['cake_type_name']) ? htmlspecialchars($type['cake_type_name']) : "Unknown";
              $image = (isset($type['image_name']) && !empty($type['image_name'])) ? 
                       "../admin_panel/uploads/" . htmlspecialchars($type['image_name']) : 
                       "default.jpg";

              echo "
              <a href='products.php?type_id=$type_id' style='text-decoration:none;'>
                  <div class='cat-card'>
                      <img src='$image' alt='$name' style='width:100%; height:200px; object-fit:cover;'>
                      <h3>$name</h3>
                  </div>
              </a>";
          }
      } else {
          echo "<p>No categories available.</p>";
      }
      ?>
    </div>
  </section>

  <!-- About -->
  <section class="about" id="about">
    <h2>About Us</h2>
    <p>
      At Cake Bliss, we believe every celebration deserves a delicious cake!  
      With over 50+ varieties, we deliver happiness baked fresh every day.  
      Join thousands of happy customers and make your moments sweeter.
    </p>
  </section>

  <!-- Contact -->
  <section id="contact" class="about">
     <h2><b>Contact Us</b></h2>
    <p>Mobile No: 8669118938</p>
    <p>Email: walkepratiksha126@gmail.com</p>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Cake Bliss. All Rights Reserved.</p>
  </footer>
</body>
</html>
