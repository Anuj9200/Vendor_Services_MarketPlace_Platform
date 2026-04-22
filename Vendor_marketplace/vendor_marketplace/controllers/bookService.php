<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$service_id = $_POST['service_id'];
$date = $_POST['date'];

$sql = "INSERT INTO bookings (user_id, service_id, booking_date) 
VALUES ('$user_id','$service_id','$date')";

if($conn->query($sql)){
    echo "Service Booked Successfully";
} else {
    echo "Error: " . $conn->error;
}
?>