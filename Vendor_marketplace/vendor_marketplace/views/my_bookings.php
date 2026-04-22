<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];
?>

<?php include("navbar.php"); ?>

<h2>My Bookings</h2>

<?php
$result = $conn->query("
    SELECT services.title, bookings.booking_date, bookings.status 
    FROM bookings 
    JOIN services ON bookings.service_id = services.id 
    WHERE bookings.user_id = '$user_id'
");

while($row = $result->fetch_assoc()){
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>
            <h3>".$row['title']."</h3>
            <p>Date: ".$row['booking_date']."</p>
            <p>Status: ".$row['status']."</p>
          </div>";
}
?>