<?php
session_start();
include("../config/db.php");

$vendor_id = $_SESSION['user_id'];
$title = $_POST['title'];
$description = $_POST['description'];
$price = $_POST['price'];

$sql = "INSERT INTO services (vendor_id, title, description, price)
VALUES ('$vendor_id','$title','$description','$price')";

if($conn->query($sql)){
    echo "Service Added Successfully";
} else {
    echo "Error: " . $conn->error;
}
?>