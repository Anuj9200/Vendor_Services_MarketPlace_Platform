<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="navbar">

    <a href="/vendor_marketplace/views/dashboard.php">Dashboard</a>

    <!-- USER ONLY -->
    <?php if($_SESSION['role'] == 'user'){ ?>
        <a href="/vendor_marketplace/views/services.php">Services</a>
        <a href="/vendor_marketplace/views/my_bookings.php">My Bookings</a>
    <?php } ?>

    <!-- VENDOR ONLY -->
    <?php if($_SESSION['role'] == 'vendor'){ ?>
        <a href="/vendor_marketplace/views/add_service.php">Add Service</a>
        <a href="/vendor_marketplace/views/vendor_bookings.php">Vendor Panel</a>
    <?php } ?>

    <a href="/vendor_marketplace/views/logout.php">Logout</a>

</div>