<?php
session_start();
$conn = new mysqli("localhost", "root", "0995", "cakeshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM user WHERE email=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_name'] = $row['user_name'];
        header("Location: index.php"); // Redirect to home page after login
        exit;
    } else {
        $message = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cake Shop Login</title>
    <style>
        body {
            background: linear-gradient(to right, #ffb6c1, #fff0f5);
            font-family: 'Poppins', sans-serif;
        }
        .login-container {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 0px 10px #888;
        }
        h2 {
            text-align: center;
            color: #d63384;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input[type="submit"] {
            background-color: #ff66b2;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #e0559a;
        }
        .error {
            color: red;
            text-align: center;
        }
        .register {
            text-align: center;
            margin-top: 15px;
        }
        .register a {
            color: #d63384;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login to Cake Shop</h2>
        <form method="POST" action="">
            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <input type="submit" value="Login">

            <?php if($message != "") echo "<p class='error'>$message</p>"; ?>
        </form>
        <div class="register">
            Don’t have an account? <a href="register.php">Register Here</a>
        </div>
    </div>
</body>
</html>
