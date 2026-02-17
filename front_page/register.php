
<?php
$conn = new mysqli("localhost", "root", "0995", "cakeshop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name']);
    $cont_no = trim($_POST['cont_no']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $address = trim($_POST['address']);

    if (!empty($user_name) && !empty($cont_no) && !empty($email) && !empty($password) && !empty($address)) {

        // Check if email already exists
        $check = $conn->prepare("SELECT * FROM user WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already registered!";
        } else {
            $stmt = $conn->prepare("INSERT INTO user (user_name, cont_no, email, password, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $user_name, $cont_no, $email, $password, $address);
            if ($stmt->execute()) {
                $message = "Registration successful! 🎉 <a href='login.php'>Login here</a>";
            } else {
                $message = "Error: " . $stmt->error;
            }
        }
    } else {
        $message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Cake Bliss</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #ffdde1, #ee9ca7);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .register-box {
        background: #fff;
        padding: 35px 40px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        width: 400px;
        text-align: center;
    }
    .register-box h2 {
        color: #e91e63;
        margin-bottom: 20px;
    }
    .input-box {
        margin-bottom: 15px;
        text-align: left;
    }
    .input-box label {
        font-weight: bold;
        color: #555;
    }
    .input-box input, textarea {
        width: 100%;
        padding: 8px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 5px;
    }
    .btn {
        background-color: #e91e63;
        color: white;
        border: none;
        padding: 10px 20px;
        width: 100%;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
    }
    .btn:hover {
        background-color: #d81b60;
    }
    .message {
        margin-bottom: 10px;
        font-weight: bold;
        color: green;
    }
    .error {
        color: red;
    }
    a {
        color: #e91e63;
        font-weight: bold;
        text-decoration: none;
    }
</style>
</head>
<body>
<div class="register-box">
    <h2>Create Your Cake Bliss Account 🎂</h2>

    <?php 
    if ($message) {
        echo "<div class='message'>$message</div>";
    }
    ?>

    <form method="POST" action="">
        <div class="input-box">
            <label>Full Name:</label>
            <input type="text" name="user_name" required>
        </div>
        <div class="input-box">
            <label>Contact No:</label>
            <input type="text" name="cont_no" required>
        </div>
        <div class="input-box">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div class="input-box">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <div class="input-box">
            <label>Address:</label>
            <textarea name="address" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login Here</a></p>
</div>
</body>
</html>
