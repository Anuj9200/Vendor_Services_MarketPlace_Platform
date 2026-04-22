<?php
include("../config/db.php");

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE bookings SET status='$status' WHERE id='$id'";

if($conn->query($sql)){
    echo "Booking Updated";
} else {
    echo "Error: " . $conn->error;
}
?>