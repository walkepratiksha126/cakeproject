<?php
session_start();
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cake_id'], $_POST['qty'])) {
    $cake_id = intval($_POST['cake_id']);
    $qty     = intval($_POST['qty']);

    if ($cake_id > 0 && $qty > 0) {
        $order_book_date = date("Y-m-d H:i:s");
        $order_reg_date  = date("Y-m-d H:i:s");
        $deliver_date    = date("Y-m-d", strtotime("+3 days"));
        $arrival_date    = date("Y-m-d", strtotime("+2 days"));

        $sql = "INSERT INTO `order` (user_id, order_book_date, order_reg_date, deliver_date, arrival_date, cake_id, qty1) 
                VALUES ('$user_id', '$order_book_date', '$order_reg_date', '$deliver_date', '$arrival_date', '$cake_id', '$qty')";

        if ($conn->query($sql)) {
            // ✅ order jhalya nantar cart madhun delete karaycha asel tar
            $conn->query("DELETE FROM cart WHERE cake_id='$cake_id' AND user_id='$user_id'");
            
            header("Location: my_orders.php?success=1");
            exit;
        } else {
            echo "❌ Error inserting order: " . $conn->error;
        }
    } else {
        echo "Invalid data!";
    }
} else {
    echo "Invalid request!";
}
?>
