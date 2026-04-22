<?php
session_start();
include("../config/db.php");

$vendor_id = $_SESSION['user_id'];
?>

<?php include("navbar.php"); ?>

<h2>Vendor Bookings</h2>

<?php
$result = $conn->query("
    SELECT bookings.id, services.title, bookings.booking_date, bookings.status 
    FROM bookings 
    JOIN services ON bookings.service_id = services.id 
    WHERE services.vendor_id = '$vendor_id'
");

while($row = $result->fetch_assoc()){
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>
            <h3>".$row['title']."</h3>
            <p>Date: ".$row['booking_date']."</p>
            <p>Status: ".$row['status']."</p>

         <a href='/vendor_marketplace/controllers/updateBooking.php?id=".$row['id']."&status=accepted'>
        <button style='background:green; color:white;'>Accept</button>
      </a>

      <a href='/vendor_marketplace/controllers/updateBooking.php?id=".$row['id']."&status=rejected'>
        <button style='background:red; color:white;'>Reject</button>
      </a>
          </div>";
}
?>