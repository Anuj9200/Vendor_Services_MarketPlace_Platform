<?php
$conn = new mysqli("localhost", "root", "", "vendor_marketplace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>