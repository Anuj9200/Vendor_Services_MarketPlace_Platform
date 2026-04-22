<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="body1">

<div class="container1">
    <div class="login-box">
        <h2>Login</h2>

        <form action="../controllers/loginController.php" method="POST">
            
            <div class="input-box">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" class="btn">Login</button>

            <p class="register-text">
                Don’t have an account? 
                <a href="register.php">Register</a>
            </p>

        </form>
    </div>
</div>

</body>
</html>