<?php
session_start();
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

// Delete item
if(isset($_GET['delete'])){
    $cart_id = intval($_GET['delete']);
    $conn->query("DELETE FROM cart WHERE cart_id=$cart_id AND user_id=$user_id");
}

// Update quantity
if(isset($_POST['update'])){
    $cart_id = intval($_POST['cart_id']);
    $qty = intval($_POST['qty']);
    $update = $conn->prepare("UPDATE cart SET qty=? WHERE cart_id=? AND user_id=?");
    $update->bind_param("iii", $qty, $cart_id, $user_id);
    $update->execute();
}
$sql = "SELECT c.cart_id, c.cake_id, c.qty, p.descr, p.image_name, p.price 
        FROM cart c 
        JOIN cake_product p ON c.cake_id = p.cake_id 
        WHERE c.user_id=?";

// Fetch cart items with product info
// $sql = "SELECT c.cart_id, c.qty, p.descr, p.image_name, p.price 
//         FROM cart c 
//         JOIN cake_product p ON c.cake_id = p.cake_id 
//         WHERE c.user_id=?";
$stmt = $conn->prepare($sql);
if(!$stmt) die("Prepare failed: ".$conn->error);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
}
h2 {
    color: #333;
    margin: 20px 0;
    font-size: 28px;
    text-align:center;
}
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}
th, td {
    padding: 12px 15px;
    text-align: center;
}
th {
    background-color: #ff6f61;
    color: #fff;
    text-transform: uppercase;
    font-size: 14px;
}
tr:nth-child(even) {
    background-color: #f2f2f2;
}
tr:hover {
    background-color: #ffecec;
    transition: 0.3s;
}
td img {
    border-radius: 8px;
}
input[type="number"] {
    width: 60px;
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    text-align: center;
}
input[type="submit"] {
    padding: 6px 12px;
    background-color: #ff6f61;
    border: none;
    color: white;
    border-radius: 4px;
    cursor: pointer;
    transition: 0.3s;
}
input[type="submit"]:hover {
    background-color: #ff3b2f;
}
a {
    color: #ff6f61;
    text-decoration: none;
    font-weight: bold;
}
a:hover {
    color: #ff3b2f;
}
strong {
    font-size: 16px;
}
/* Responsive */
@media(max-width:768px){
    table, th, td {
        font-size: 12px;
    }
    input[type="number"] {
        width: 50px;
    }
    img {
        width: 50px;
    }
}
</style>
</head>
<body>

<h2>My Cart</h2>
<table>
<tr>
<th>Image</th>
<th>Cake Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php 
$total_amount = 0;
while($row = $result->fetch_assoc()){ 
    $item_total = $row['price'] * $row['qty'];
    $total_amount += $item_total;
?>
<tr>
<td><img src="../admin_panel/uploads1/<?php echo $row['image_name']; ?>" width="80"></td>
<td><?php echo $row['descr']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td>
<form method="POST" action="">
<input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
<input type="number" name="qty" value="<?php echo $row['qty']; ?>" min="1">
<input type="submit" name="update" value="Update">
</form>
</td>
<td>₹<?php echo $item_total; ?></td>
<td>
<td>
    <a href="?delete=<?php echo $row['cart_id']; ?>" onclick="return confirm('Are you sure?')">Cancel</a>
    <form method="POST" action="buy_now.php" style="margin-top:5px;">
        <input type="hidden" name="cake_id" value="<?php echo $row['cake_id']; ?>">
        <input type="hidden" name="qty" value="<?php echo $row['qty']; ?>">
        <button type="submit" style="padding:6px 12px;background:#4CAF50;border:none;color:#fff;border-radius:4px;cursor:pointer;">Buy Now</button>
    </form>
</td>

</td>
</tr>
<?php } ?>

<tr>
<td colspan="4" style="text-align:right;"><strong>Total Amount:</strong></td>
<td colspan="2"><strong>₹<?php echo $total_amount; ?></strong></td>
</tr>
</table>

</body>
</html>
