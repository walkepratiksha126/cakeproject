<?php
session_start();
$conn = new mysqli("localhost","root","0995","cakeshop");

if(!isset($_SESSION['user_id'])) $_SESSION['user_id'] = 1;
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cake_id = intval($_POST['cake_id']);
    $qty = intval($_POST['qty']);

    // cake details fetch
    $cake = $conn->query("SELECT * FROM cake_product WHERE cake_id=$cake_id")->fetch_assoc();
    if (!$cake) die("Invalid Product!");

    $total = $cake['price'] * $qty;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Page</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

* {
    box-sizing: border-box;
    margin:0;
    padding:0;
    font-family: 'Poppins', sans-serif;
}

body {
    background: linear-gradient(120deg,#fceabb,#f8b500);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container {
    background:#fff;
    padding:30px 40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    width:400px;
    max-width:90%;
    text-align:center;
    animation:fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {opacity:0; transform:translateY(-20px);}
    to {opacity:1; transform:translateY(0);}
}

h2 {
    color:#e91e63;
    margin-bottom:25px;
    font-size:28px;
}

p {
    font-size:16px;
    margin-bottom:10px;
}

form {
    margin-top:20px;
}

label {
    font-weight:600;
    display:block;
    margin-bottom:6px;
    text-align:left;
}

select, input[type="hidden"] {
    width:100%;
    padding:10px 12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:15px;
}

select:focus {
    outline:none;
    border-color:#e91e63;
    box-shadow:0 0 5px rgba(233,30,99,0.3);
}

button {
    background: linear-gradient(45deg,#ff416c,#ff4b2b);
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:25px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
    font-weight:600;
}

button:hover {
    transform: translateY(-3px);
    box-shadow:0 8px 15px rgba(0,0,0,0.2);
}

strong {
    color:#333;
}
</style>
</head>
<body>
<div class="container">
    <h2>Confirm Payment</h2>
    <p><strong>Product:</strong> <?= $cake['descr'] ?></p>
    <p><strong>Price:</strong> ₹<?= $cake['price'] ?> × <?= $qty ?> = <strong>₹<?= $total ?></strong></p>

    <form method="POST" action="confirm_order.php">
        <input type="hidden" name="cake_id" value="<?= $cake_id ?>">
        <input type="hidden" name="qty" value="<?= $qty ?>">
        <input type="hidden" name="amt" value="<?= $total ?>">

        <label>Payment Mode:</label>
        <select name="payment_mode" required>
            <option value="">--Select--</option>
            <option value="Cash on Delivery">Cash on Delivery</option>
            <option value="UPI">UPI</option>
            <option value="Card">Card</option>
        </select>

        <button type="submit">Confirm Order</button>
    </form>
</div>
</body>
</html>
