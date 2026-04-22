<?php
session_start();

// 🔒 Login check
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<link rel="stylesheet" href="/vendor_marketplace/assets/css/style2.css">

<?php include("navbar.php"); ?>

<h2>Welcome <?php echo $_SESSION['user_name']; ?> 👋</h2>

<hr>

<h3>Quick Actions</h3>

<div class="action-container">

<!-- USER ACTIONS -->
<?php if($_SESSION['role'] == 'user'){ ?>

    <div class="card">
        <h3>View Services</h3>
        <p>Explore available services</p>
        <a href="services.php">
            <button class="btn">View</button>
        </a>
    </div>

    <div class="card">
        <h3>My Bookings</h3>
        <p>Track your bookings</p>
        <a href="my_bookings.php">
            <button class="btn">Open</button>
        </a>
    </div>

<?php } ?>

<!-- VENDOR ACTIONS -->
<?php if($_SESSION['role'] == 'vendor'){ ?>

    <div class="card">
        <h3>Add Service</h3>
        <p>Add new services easily</p>
        <a href="add_service.php">
            <button class="btn">Add</button>
        </a>
    </div>

    <div class="card">
        <h3>Manage Bookings</h3>
        <p>View & manage bookings</p>
        <a href="vendor_bookings.php">
            <button class="btn">Manage</button>
        </a>
    </div>

<?php } ?>

</div>