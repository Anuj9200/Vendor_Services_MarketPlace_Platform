<?php
session_start();
include("../config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

if($user && password_verify($password, $user['password'])){
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role'] = $user['role'];   // 🔥 VERY IMPORTANT

    header("Location: /vendor_marketplace/views/dashboard.php");
    exit();

} else {
    echo "Invalid Credentials";
}
?>