<?php
session_start();

// DB Connection
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check user login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // temporary user id, tu login system banavshil teva real user id ghe
}



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cake_id'], $_POST['qty'])) {
    $cake_id = intval($_POST['cake_id']);
    $qty     = intval($_POST['qty']);
    $user_id = $_SESSION['user_id'];

    if ($cake_id > 0 && $qty > 0) {
        // Order table madhe insert
        $order_book_date = date("Y-m-d H:i:s");
        
        $deliver_date    = date("Y-m-d", strtotime("+5 days"));
       

        $sql = "INSERT INTO `order` (user_id, order_book_date,  deliver_date,  cake_id, qty1) 
                VALUES ('$user_id', '$order_book_date',  '$deliver_date',  '$cake_id', '$qty')";

        if ($conn->query($sql)) {
            // Order success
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

$conn->close();
?>
