<?php
session_start();
?>
<?php include("navbar.php"); ?>
<h2>Add Service</h2>

<form action="/vendor_marketplace/controllers/addServiceController.php" method="POST">
    <input type="text" name="title" placeholder="Service Title" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="number" name="price" placeholder="Price" required><br>
    <button type="submit">Add Service</button>
</form>