<?php
session_start();

if($_SESSION['role'] != 'vendor'){
    echo "Access Denied";
    exit;
}
?>

<h2>Vendor Dashboard</h2>