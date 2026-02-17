<?php
session_start();

// DB Connection
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check user login
// if (!isset($_SESSION['user_id'])) {
//     header("Location: Login.php");
//     exit;
// }

// Get cake type id
if (isset($_GET['type_id'])) {
    $type_id = intval($_GET['type_id']);
    $sql_type = "SELECT cake_type_name FROM cake_type WHERE cake_type_id = $type_id";
    $res_type = $conn->query($sql_type);
    $type_name = $res_type->num_rows > 0 ? $res_type->fetch_assoc()['cake_type_name'] : "Unknown";
} else {
    die("Invalid Cake Type!");
}

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $cake_id = intval($_POST['cake_type_id']);
    $qty = intval($_POST['qty']);
    $user_id = $_SESSION['user_id'];

    // Check if already in cart
    $check_sql = "SELECT * FROM cart WHERE user_id='$user_id' AND cake_type_id='$cake_id'";
    $check_res = $conn->query($check_sql);

    if ($check_res->num_rows > 0) {
        // Update quantity
        $conn->query("UPDATE cart SET qty=qty+$qty WHERE user_id='$user_id' AND cake_type_id='$cake_id'");
    } else {
        // Insert new
        $conn->query("INSERT INTO cart(user_id, cake_type_id, qty) VALUES('$user_id', '$cake_id', '$qty')");
    }

    header("Location: products.php?type_id=$type_id");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $type_name ?> - Products</title>
  <style>
    body { font-family: 'Poppins', sans-serif; background: #fff; margin:0; padding:0; }
    h2 { text-align: center; color: #e91e63; margin: 20px 0; }
    .prod-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; padding: 20px; }
    .prod-card { background: #fff; border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); text-align: center; padding-bottom: 15px; }
    .prod-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 15px 15px 0 0; }
    .prod-card h3 { margin: 10px 0; font-size: 18px; }
    .price { font-size: 16px; font-weight: bold; color: #4CAF50; margin: 8px 0; }
    .cart-btn { padding: 6px 14px; background: #4CAF50; color: #fff; border: none; border-radius: 20px; cursor: pointer; margin:3px; }
    .cart-btn1 { padding: 6px 14px; background: #8b1f84ff; color: #fff; border: none; border-radius: 20px; cursor: pointer; margin:3px; }
    .cart-btn:hover { background: #388e3c; }
    .back { display:block; text-align:center; margin:20px; }
    header {
      position: sticky;
      top: 0; left: 0;
      width: 100%; 
      display: flex; 
      justify-content: space-between; 
      align-items: center;
      padding: 10px 8px;
      background: rgba(242, 113, 113, 0.9);
      backdrop-filter: blur(10px);
      z-index: 1000;
    }
    header h1 { font-size: 28px; color: #e91368ff; font-weight: bold; font-family: Georgia, serif; }
  </style>
</head>
<body>
<header>
  <h1>🍰 Cake Bliss</h1>
</header>

<h2><?= $type_name ?> Cakes</h2>
<a href="index.php" class="back">⬅ Back to Categories</a>

<div class="prod-grid">
<?php
$sql_prod = "SELECT * FROM cake_product WHERE cake_type_id = $type_id";
$res_prod = $conn->query($sql_prod);

if ($res_prod && $res_prod->num_rows > 0) {
    while ($prod = $res_prod->fetch_assoc()) {
        $cake_id = $prod['cake_id'];
        $price   = number_format($prod['price'], 2);
        $weight  = htmlspecialchars($prod['weight']);
        $descr   = htmlspecialchars($prod['descr']);
        $image   = !empty($prod['image_name']) ? "../admin_panel/uploads1/" . htmlspecialchars($prod['image_name']) : "default.jpg";
?>
    <div class='prod-card'>
        <img src="<?= $image ?>" alt="<?= $descr ?>">
        <h3><?= $descr ?></h3>
        <div class='price'><?= $weight ?> kg - ₹<?= $price ?></div>

        <form method="POST" action="add_to_cart.php">
    <input type="hidden" name="cake_id" value="<?php echo $cake_id; ?>">
    <label>Qty:</label>
    <input type="number" name="qty" value="1" min="1" style="width:50px;">
    <button type="submit" class="cart-btn">Add to Cart</button>
</form>


       
       <form action="payment_page.php" method="POST">
   <input type="hidden" name="cake_id" value="<?= $cake_id ?>">
   <input type="number" name="qty" value="1" min="1">
   <button type="submit" class="cart-btn1">Buy Now</button>
</form>



    </div>
<?php
    }
} else {
    echo "<p style='text-align:center;'>No products found!</p>";
}
?>
</div>
</body>
</html>
