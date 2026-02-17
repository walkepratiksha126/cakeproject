<?php
session_start();
$conn = new mysqli("localhost", "root", "0995", "cakeshop");

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
$user_id = $_SESSION['user_id'];

// Cancel order
if (isset($_GET['cancel'])) {
    $cancel_id = intval($_GET['cancel']); 
    $del = "DELETE FROM `order` WHERE order_id = '$cancel_id' AND user_id = '$user_id'";
    if ($conn->query($del)) {
        echo "<p class='msg cancel'>❌ Order #$cancel_id cancelled successfully!</p>";
    } else {
        echo "<p class='msg error'>Error cancelling order!</p>";
    }
}

// Fetch orders
$sql = "SELECT o.order_id, o.order_book_date, o.deliver_date, 
               o.qty1, p.descr, p.weight, p.price
        FROM `order` o
        JOIN cake_product p ON o.cake_id = p.cake_id
        WHERE o.user_id = '$user_id'
        ORDER BY o.order_id DESC";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f7f7f7;
    margin:0;
    padding:0;
}
h2 {
    text-align:center;
    color:#e91e63;
    font-size:32px;
    margin:30px 0;
}
.msg {
    text-align:center;
    padding:10px 20px;
    border-radius:5px;
    margin-bottom:15px;
    font-weight:bold;
    width:fit-content;
    margin:auto;
}
.msg.cancel {
    background-color:#ffcccc;
    color:#b30000;
}
.msg.error {
    background-color:#ffd1b3;
    color:#cc3300;
}
table {
    width:90%;
    margin:auto;
    border-collapse: collapse;
    background:#fff;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    border-radius:10px;
    overflow:hidden;
}
th, td {
    padding:12px 15px;
    text-align:center;
}
th {
    background:#e91e63;
    color:white;
    text-transform:uppercase;
    letter-spacing:0.5px;
    font-size:14px;
}
tr:nth-child(even) {
    background:#fdf0f5;
}
tr:hover {
    background:#ffe0ef;
    transition:0.3s;
}
td a {
    text-decoration:none;
    color:white;
    background:#ff3b2f;
    padding:6px 12px;
    border-radius:5px;
    font-weight:bold;
    transition:0.3s;
}
td a:hover {
    background:#e60000;
}
@media(max-width:768px){
    table, th, td {
        font-size:12px;
    }
    td a {
        padding:4px 8px;
        font-size:12px;
    }
}
</style>
</head>
<body>

<h2>My Orders</h2>

<?php
if (isset($_GET['success'])) {
    echo "<p class='msg success'>✅ Order placed successfully!</p>";
}

if ($res && $res->num_rows > 0) {
    echo "<table>
            <tr>
              <th>Order ID</th>
              <th>Product</th>
              <th>Weight</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Total</th>
              <th>Booked</th>
              <th>Delivery</th>
              <th>Action</th>
            </tr>";
   while ($row = $res->fetch_assoc()) {
    $total = $row['qty1'] * $row['price'];
    echo "<tr>
            <td>{$row['order_id']}</td>
            <td>{$row['descr']}</td>
            <td>{$row['weight']} kg</td>
            <td>{$row['qty1']}</td>
            <td>₹{$row['price']}</td>
            <td>₹$total</td>
            <td>{$row['order_book_date']}</td>
            <td>{$row['deliver_date']}</td>
            <td>
                <a href='?cancel={$row['order_id']}' 
                   onclick=\"return confirm('Are you sure you want to cancel this order?');\">
                   Cancel
                </a>
            </td>
          </tr>";
}
    echo "</table>";
} else {
    echo "<p style='text-align:center;margin-top:20px;font-size:18px;'>No orders yet!</p>";
}
?>

</body>
</html>
