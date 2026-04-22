<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/style1.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <form action="/vendor_marketplace/controllers/registerController.php" method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <select name="role">
            <option value="user">User</option>
            <option value="vendor">Vendor</option>
        </select>
        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>