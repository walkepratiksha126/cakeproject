<?php
session_start();
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

error_reporting(E_ALL);
ini_set('display_errors', 1);

// User session check
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // Testing साठी valid user_id
}
$user_id = $_SESSION['user_id'];

// POST check
if (!isset($_POST['cake_id']) || !isset($_POST['qty'])) {
    die("Invalid Request! Data missing.");
}

$cake_id = intval($_POST['cake_id']);
$qty     = intval($_POST['qty']);

// Existing check
// $check = $conn->prepare("SELECT qty FROM cart WHERE user_id=? AND cake_id=?");
// $check->bind_param("ii", $user_id, $cake_id);
// $check->execute();
// $res = $check->get_result();
$check = $conn->prepare("SELECT qty FROM cart WHERE user_id=? AND cake_id=?");
if(!$check){
    die("Prepare failed: " . $conn->error);
}
$check->bind_param("ii", $user_id, $cake_id);
$check->execute();
$res = $check->get_result();



if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $new_qty = $row['qty'] + $qty;

    $update = $conn->prepare("UPDATE cart SET qty=? WHERE user_id=? AND cake_id=?");
    $update->bind_param("iii", $new_qty, $user_id, $cake_id);
    if (!$update->execute()) {
        die("Update Error: " . $update->error);
    }
} else {
    $insert = $conn->prepare("INSERT INTO cart (user_id, cake_id, qty) VALUES (?,?,?)");
    $insert->bind_param("iii", $user_id, $cake_id, $qty);
    if (!$insert->execute()) {
        die("Insert Error: " . $insert->error);
    }
}

header("Location: cart_page.php");
exit;
?>
