<?php
session_start();
include("../config/db.php");
?>

<?php include("navbar.php"); ?>

<h2>Available Services</h2>

<!-- 🔍 SEARCH BAR -->
<form method="GET">
    <input type="text" name="search" placeholder="Search services..." 
           style="padding:5px;">
    <button type="submit">Search</button>
</form>

<br>

<?php
// 🔥 SEARCH LOGIC
if(isset($_GET['search'])){
    $search = $_GET['search'];

    $result = $conn->query("
        SELECT services.*, users.name 
        FROM services 
        JOIN users ON services.vendor_id = users.id
        WHERE services.title LIKE '%$search%'
    ");
} else {
    $result = $conn->query("
        SELECT services.*, users.name 
        FROM services 
        JOIN users ON services.vendor_id = users.id
    ");
}

// 🔥 DISPLAY SERVICES
while($row = $result->fetch_assoc()){
    echo "<div style='border:1px solid #ccc; padding:15px; margin:10px; width:300px; display:inline-block; vertical-align:top;'>
            <h3>".$row['title']."</h3>
            <p>".$row['description']."</p>
            <p><b>Price:</b> ".$row['price']."</p>
            <p><b>Vendor:</b> ".$row['name']."</p>

            <form action='/vendor_marketplace/controllers/bookService.php' method='POST'>
                <input type='hidden' name='service_id' value='".$row['id']."'>
                <input type='date' name='date' required><br><br>
                <button style='padding:5px 10px;'>Book Now</button>
            </form>
          </div>";
}
?>