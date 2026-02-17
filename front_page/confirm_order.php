<?php
session_start();
$conn = new mysqli("localhost", "root", "0995", "cakeshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Temporary user
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cake_id = intval($_POST['cake_id']);
    $qty     = intval($_POST['qty']);
    $amt     = floatval($_POST['amt']);
    $mode    = $_POST['payment_mode'];

    // Dates
    $order_date   = date("Y-m-d H:i:s");
    $deliver_date = date("Y-m-d", strtotime("+3 days"));

    // Payment status
    $status = ($mode == "Cash on Delivery") ? "Pending" : "Paid";

    // Insert into order table
    $stmt = $conn->prepare("INSERT INTO `order` (user_id, order_book_date, deliver_date, cake_id, qty1, payment_status)
                            VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed (order): " . $conn->error);
    }

    $stmt->bind_param("isssis", $user_id, $order_date, $deliver_date, $cake_id, $qty, $status);

    if (!$stmt->execute()) {
        die("Execute failed (order): " . $stmt->error);
    }

    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert into payment table (optional)
    $stmt2 = $conn->prepare("INSERT INTO payment(order_id, amt, payment_mode) VALUES (?, ?, ?)");
    if ($stmt2) {
        $stmt2->bind_param("ids", $order_id, $amt, $mode);
        $stmt2->execute();
        $stmt2->close();
    }

    echo "<script>
            alert('🎉 Payment Successful! Your order is confirmed.');
            window.location.href = 'my_orders.php';
          </script>";
    exit;

} else {
    echo "Invalid Request!";
}
?>
