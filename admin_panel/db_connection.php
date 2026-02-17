<?php
$host = "localhost";
$user = "root";  
$pass = "0995";      
$db   = "cakeshop"; 

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>
